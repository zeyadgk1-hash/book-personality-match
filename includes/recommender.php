<?php
/**
 * The recommendation engine ("personality match").
 *
 * For every book we combine four signals into a 0..100 match score:
 *   30%  genres      - how much of the book's genres the reader likes
 *   20%  tropes      - same idea for tropes
 *   35%  personality - closeness between the reader's trait profile
 *                      (pace, tone, world, depth, emotion) and the book's
 *   15%  community   - smoothed average rating from other readers
 *
 * The reader's own star ratings refine the result: books they rated 4-5
 * boost their genres/tropes and pull their trait profile slightly towards
 * those books; low ratings push the other way.
 */

const REC_WEIGHT_GENRE   = 0.30;
const REC_WEIGHT_TROPE   = 0.20;
const REC_WEIGHT_TRAITS  = 0.35;
const REC_WEIGHT_RATING  = 0.15;

/** Score of one book's genres/tropes against the reader's affinity map (-1..1). */
function affinity_score(array $items, array $affinity): float
{
    if (!$items) {
        return 0.0;
    }
    $vals = [];
    foreach ($items as $it) {
        $vals[] = $affinity[$it['id']] ?? 0.0;
    }
    $score = 0.5 * max($vals) + 0.5 * (array_sum($vals) / count($vals));
    return max(-1.0, min(1.0, $score));
}

/**
 * Score every book for a user.
 * @param bool $includeRated also return books the user already rated
 * @return array books with 'match' (0-100), 'breakdown' and 'reasons', best first
 */
function score_books_for_user(int $userId, bool $includeRated = false): array
{
    $prefs   = prefs_get($userId);
    $traits  = get_traits();
    $ratings = user_ratings($userId);
    $books   = attach_taxonomy(db_all(book_select_sql() . ' ORDER BY b.id'));
    $bookTraits = all_book_traits();

    $byId = [];
    foreach ($books as $b) {
        $byId[(int) $b['id']] = $b;
    }

    // Affinity maps: chosen items start at 1.0, ratings add or subtract up to 0.5 each.
    $genreAff = [];
    $tropeAff = [];
    foreach ($prefs['genres'] as $id) {
        $genreAff[$id] = 1.0;
    }
    foreach ($prefs['tropes'] as $id) {
        $tropeAff[$id] = 1.0;
    }
    $liked = [];
    foreach ($ratings as $bookId => $rating) {
        if (!isset($byId[$bookId])) {
            continue;
        }
        $delta = (($rating - 3) / 2) * 0.5;
        foreach ($byId[$bookId]['genres'] as $g) {
            $genreAff[$g['id']] = ($genreAff[$g['id']] ?? 0.0) + $delta;
        }
        foreach ($byId[$bookId]['tropes'] as $t) {
            $tropeAff[$t['id']] = ($tropeAff[$t['id']] ?? 0.0) + $delta;
        }
        if ($rating >= 4) {
            $liked[] = $bookId;
        }
    }

    // Effective personality: quiz answers nudged towards the books the reader loved.
    $eff = [];
    foreach ($traits as $t) {
        $tid  = (int) $t['id'];
        $base = (float) ($prefs['traits'][$tid] ?? 3);
        $sum = 0.0;
        $n   = 0;
        foreach ($liked as $bid) {
            if (isset($bookTraits[$bid][$tid])) {
                $sum += $bookTraits[$bid][$tid];
                $n++;
            }
        }
        $eff[$tid] = $n ? 0.75 * $base + 0.25 * ($sum / $n) : $base;
    }

    $scored = [];
    foreach ($books as $b) {
        $bid = (int) $b['id'];
        if (!$includeRated && isset($ratings[$bid])) {
            continue;
        }

        $genreScore = affinity_score($b['genres'], $genreAff);
        $tropeScore = affinity_score($b['tropes'], $tropeAff);

        $diffs = [];
        $diffSum = 0.0;
        foreach ($traits as $t) {
            $tid = (int) $t['id'];
            if (isset($bookTraits[$bid][$tid])) {
                $diffs[$tid] = abs($eff[$tid] - $bookTraits[$bid][$tid]);
                $diffSum += $diffs[$tid];
            }
        }
        $traitScore = $diffs ? max(0.0, 1 - ($diffSum / count($diffs)) / 3) : 0.5;

        $communityScore = max(0.0, min(1.0, ((float) $b['bayes_rating'] - 1) / 4));

        $final = REC_WEIGHT_GENRE * $genreScore
               + REC_WEIGHT_TROPE * $tropeScore
               + REC_WEIGHT_TRAITS * $traitScore
               + REC_WEIGHT_RATING * $communityScore;
        $final = max(0.0, min(1.0, $final));

        $b['match']     = (int) round($final * 100);
        $b['breakdown'] = [
            'Genres'      => (int) round(max(0, $genreScore) * 100),
            'Tropes'      => (int) round(max(0, $tropeScore) * 100),
            'Personality' => (int) round($traitScore * 100),
            'Community'   => (int) round($communityScore * 100),
        ];
        $b['reasons'] = match_reasons($b, $genreAff, $tropeAff, $traits, $diffs, $bookTraits[$bid] ?? []);
        $scored[] = $b;
    }

    usort($scored, function ($a, $b) {
        if ($a['match'] !== $b['match']) {
            return $b['match'] <=> $a['match'];
        }
        return (float) $b['bayes_rating'] <=> (float) $a['bayes_rating'];
    });
    return $scored;
}

function recommend_for_user(int $userId, int $limit = 12): array
{
    return array_slice(score_books_for_user($userId, false), 0, $limit);
}

/** Match info for a single book (used on the book page). */
function match_for_book(int $userId, int $bookId): ?array
{
    foreach (score_books_for_user($userId, true) as $b) {
        if ((int) $b['id'] === $bookId) {
            return $b;
        }
    }
    return null;
}

/** Human readable "why we picked this" bullets. */
function match_reasons(array $book, array $genreAff, array $tropeAff, array $traits, array $diffs, array $bookTraitValues): array
{
    $reasons = [];

    $g = [];
    foreach ($book['genres'] as $x) {
        if (($genreAff[$x['id']] ?? 0) > 0) {
            $g[] = $x['name'];
        }
    }
    if ($g) {
        $reasons[] = 'Matches your taste for ' . implode(' & ', array_slice($g, 0, 2));
    }

    $t = [];
    foreach ($book['tropes'] as $x) {
        if (($tropeAff[$x['id']] ?? 0) > 0) {
            $t[] = $x['name'];
        }
    }
    if ($t) {
        $reasons[] = 'Has tropes you love: ' . implode(', ', array_slice($t, 0, 3));
    }

    // The two personality dimensions where the book is closest to the reader (and clearly not "in the middle").
    asort($diffs);
    $byId = [];
    foreach ($traits as $tr) {
        $byId[(int) $tr['id']] = $tr;
    }
    $used = 0;
    foreach ($diffs as $tid => $diff) {
        if ($used >= 2 || $diff > 0.8) {
            break;
        }
        $val = $bookTraitValues[$tid] ?? 3;
        if ($val === 3) {
            continue;
        }
        $label = $val >= 4 ? $byId[$tid]['high_label'] : $byId[$tid]['low_label'];
        $reasons[] = $byId[$tid]['name'] . ': ' . $label . ' - just like your style';
        $used++;
    }

    if ((int) $book['review_count'] >= 2 && (float) $book['avg_rating'] >= 4.0) {
        $reasons[] = 'Loved by readers (' . number_format((float) $book['avg_rating'], 1) . ' from ' . (int) $book['review_count'] . ' reviews)';
    }

    return array_slice($reasons, 0, 4);
}

/**
 * Reader "archetypes": the reader's 5 trait answers are compared with these
 * prototype vectors [pace, tone, world, depth, emotion] and the nearest wins.
 */
function reader_archetypes(): array
{
    return [
        ['name' => 'The Adventurer',   'vec' => [5, 4, 5, 2, 3], 'text' => 'You want momentum, wonder and a hero worth cheering for. Big quests and bigger worlds are your comfort zone.'],
        ['name' => 'The Detective',    'vec' => [4, 2, 1, 3, 1], 'text' => 'You read with a magnifying glass. Clues, twists and a satisfying "aha!" matter more than anything else.'],
        ['name' => 'The Romantic',     'vec' => [2, 3, 1, 2, 5], 'text' => 'You read for the feelings. Slow-building connections and characters who stay with you long after the last page.'],
        ['name' => 'The Philosopher',  'vec' => [2, 2, 3, 5, 2], 'text' => 'You enjoy books that argue back. Big ideas, layered ideas and the patience to sit with a hard question.'],
        ['name' => 'The Dreamer',      'vec' => [2, 4, 5, 3, 4], 'text' => 'Lyrical, imaginative and a little magical. You love getting lost in atmosphere and beautifully built worlds.'],
        ['name' => 'The Thrill-Seeker','vec' => [5, 1, 2, 2, 3], 'text' => 'Fast, dark and impossible to put down. You want your heart racing and the next chapter already open.'],
        ['name' => 'The Optimist',     'vec' => [3, 5, 2, 1, 3], 'text' => 'You read to feel good. Warm, hopeful and easy stories (or practical ideas) that leave you lighter than before.'],
        ['name' => 'The Empath',       'vec' => [3, 2, 1, 4, 5], 'text' => 'You want stories that move you. Honest, human, sometimes heartbreaking books about how people really live and change.'],
    ];
}

/** @param array $traitValues [trait_code => value] */
function reader_archetype(array $traitValues): array
{
    $codes  = ['pace', 'tone', 'realism', 'depth', 'emotion'];
    $best   = null;
    $bestD  = INF;
    foreach (reader_archetypes() as $a) {
        $d = 0.0;
        foreach ($codes as $i => $c) {
            $d += pow(($traitValues[$c] ?? 3) - $a['vec'][$i], 2);
        }
        if ($d < $bestD) {
            $bestD = $d;
            $best  = $a;
        }
    }
    return $best;
}

/** Convert [trait_id => value] to [trait_code => value]. */
function traits_by_code(array $traitsById, array $traits): array
{
    $out = [];
    foreach ($traits as $t) {
        $out[$t['code']] = $traitsById[(int) $t['id']] ?? 3;
    }
    return $out;
}
