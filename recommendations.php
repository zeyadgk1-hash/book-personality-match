<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$uid  = (int) $user['id'];

if (!prefs_complete($uid)) {
    flash('info', 'Take the short quiz first so we can learn your reading personality.');
    redirect('quiz.php');
}

$traits    = get_traits();
$prefs     = prefs_get($uid);
$archetype = reader_archetype(traits_by_code($prefs['traits'], $traits));
$recs      = recommend_for_user($uid, RECS_LIMIT);

// Genre chips for the client-side filter.
$chips = [];
foreach ($recs as $r) {
    foreach ($r['genres'] as $g) {
        $chips[$g['id']] = $g['name'];
    }
}
asort($chips);

render('recommendations', [
    'pageTitle'  => 'Your matches',
    'active'     => 'matches',
    'user'       => $user,
    'traits'     => $traits,
    'traitVals'  => $prefs['traits'],
    'archetype'  => $archetype,
    'recs'       => $recs,
    'chips'      => $chips,
    'ratedCount' => count(user_ratings($uid)),
]);
