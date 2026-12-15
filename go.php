<?php
// Скрытый серверный редирект для MyLead
$default_link = "https://safeoffers.pro" . "/a/qxwmZi23GcoE10";

$country_links = [
    'pl' => $default_link,
    'nl' => $default_link,
    'be' => $default_link,
    'sv' => $default_link,
    'pt' => $default_link,
    'fr' => $default_link,
    'es' => $default_link,
    'it' => $default_link,
];

$c = isset($_GET['c']) ? preg_replace('/[^a-z]/', '', strtolower($_GET['c'])) : 'eu';
$btn = isset($_GET['b']) ? preg_replace('/[^0-9]/', '', $_GET['b']) : '1';

$target = isset($country_links[$c]) ? $country_links[$c] : $default_link;
$separator = (strpos($target, '?') !== false) ? '&' : '?';
$final_url = $target . $separator . 'ml_sub1=' . urlencode($c) . '&ml_sub2=btn_' . urlencode($btn);

header("Location: " . $final_url, true, 302);
exit;
