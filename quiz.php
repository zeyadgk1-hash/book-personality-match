<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

const QUIZ_MAX_GENRES = 6;
const QUIZ_MAX_TROPES = 8;

$user = current_user();
$uid  = (int) $user['id'];

$genres      = get_genres();
$tropes      = get_tropes();
$traits      = get_traits();
$ratingBooks = books_for_quiz(12);

$existing        = prefs_get($uid);
$existingRatings = user_ratings($uid);

$values = [
    'genres'  => $existing['genres'],
    'tropes'  => $existing['tropes'],
    'traits'  => $existing['traits'],
    'ratings' => $existingRatings,
];
$errors = [];

if (is_post()) {
    csrf_verify();

    $validGenres = array_map('intval', array_column($genres, 'id'));
    $validTropes = array_map('intval', array_column($tropes, 'id'));

    $genreIds = array_values(array_intersect(req_int_list($_POST['genres'] ?? null), $validGenres));
    $tropeIds = array_values(array_intersect(req_int_list($_POST['tropes'] ?? null), $validTropes));

    $traitVals = [];
    $rawTraits = (isset($_POST['traits']) && is_array($_POST['traits'])) ? $_POST['traits'] : [];
    foreach ($traits as $t) {
        $tid = (int) $t['id'];
        $v   = $rawTraits[$tid] ?? null;
        if (is_scalar($v) && ctype_digit((string) $v) && (int) $v >= 1 && (int) $v <= 5) {
            $traitVals[$tid] = (int) $v;
        }
    }

    $newRatings = [];
    $rawRatings = (isset($_POST['ratings']) && is_array($_POST['ratings'])) ? $_POST['ratings'] : [];
    foreach (array_map('intval', array_column($ratingBooks, 'id')) as $bid) {
        $v = $rawRatings[$bid] ?? 0;
        if (is_scalar($v) && ctype_digit((string) $v) && (int) $v >= 1 && (int) $v <= 5) {
            $newRatings[$bid] = (int) $v;
        }
    }

    if (count($genreIds) < 1) {
        $errors['genres'] = 'Pick at least one genre.';
    } elseif (count($genreIds) > QUIZ_MAX_GENRES) {
        $errors['genres'] = 'Pick up to ' . QUIZ_MAX_GENRES . ' genres.';
    }
    if (count($tropeIds) < 1) {
        $errors['tropes'] = 'Pick at least one trope.';
    } elseif (count($tropeIds) > QUIZ_MAX_TROPES) {
        $errors['tropes'] = 'Pick up to ' . QUIZ_MAX_TROPES . ' tropes.';
    }
    if (count($traitVals) !== count($traits)) {
        $errors['traits'] = 'Please answer all of the personality questions.';
    }

    $values = [
        'genres'  => $genreIds,
        'tropes'  => $tropeIds,
        'traits'  => $traitVals,
        'ratings' => $newRatings + $existingRatings,
    ];

    if (!$errors) {
        prefs_save($uid, $genreIds, $tropeIds, $traitVals, $newRatings);
        flash('success', 'Your reading personality is saved. Here are your matches!');
        redirect('recommendations.php');
    }
}

render('quiz', [
    'pageTitle'   => 'Reading personality quiz',
    'active'      => 'quiz',
    'genres'      => $genres,
    'tropes'      => $tropes,
    'traits'      => $traits,
    'ratingBooks' => $ratingBooks,
    'values'      => $values,
    'errors'      => $errors,
    'maxGenres'   => QUIZ_MAX_GENRES,
    'maxTropes'   => QUIZ_MAX_TROPES,
]);
