<?php
require_once __DIR__ . '/include/config.php';
header('Content-Type: application/xml; charset=utf-8');
$base = 'https://kjohnpublicschool.com/';
$pages = array('index.php', 'our-founder.php', 'kjohn-aims.php', 'mes.php', 'principal.php', 'vice-principal.php', 'school-incharge.php', 'infrastructure.php', 'admission.php', 'online-reg.php', 'fees-structure.php', 'mandatory-disclosures.php', 'school-particulars.php', 'school-managing-committee.php', 'cash.php', 'transport.php', 'pta.php', 'staff-list.php', 'tc-leave-record.php', 'gallery.php', 'recent_news.php', 'recent_events.php', 'contact.php');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $page) {
    $file = KJPS_ROOT . '/' . $page;
    echo '  <url><loc>' . $base . $page . '</loc><lastmod>' . date('Y-m-d', is_file($file) ? filemtime($file) : time()) . '</lastmod><changefreq>monthly</changefreq></url>' . "\n";
}
foreach (db_all("SELECT id, date FROM recent_news WHERE (is_published IS NULL OR is_published = 1) ORDER BY date DESC LIMIT 100") as $news) {
    echo '  <url><loc>' . $base . 'recent_news.php?newsid=' . (int) $news['id'] . '</loc><lastmod>' . e(date('Y-m-d', strtotime($news['date'] ?: 'now'))) . '</lastmod></url>' . "\n";
}
foreach (db_all("SELECT id, date FROM recent_events WHERE (is_published IS NULL OR is_published = 1) ORDER BY date DESC LIMIT 100") as $event) {
    echo '  <url><loc>' . $base . 'recent_events.php?eventid=' . (int) $event['id'] . '</loc><lastmod>' . e(date('Y-m-d', strtotime($event['date'] ?: 'now'))) . '</lastmod></url>' . "\n";
}
echo '</urlset>';
