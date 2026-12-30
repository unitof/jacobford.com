<!DOCTYPE html>
<?php
require_once(__DIR__ . '/../php/functions.php');
$data = json_decode(file_get_contents(__DIR__ . '/content.json'), true, flags: JSON_THROW_ON_ERROR);
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<html lang="en">
<head>
<?php htmlhead('resume', 'Résumé · Jacob Ford'); ?>
<link rel="stylesheet" href="/css/recent-work.css">
<meta name="description" content="Jacob Ford — independent design and engineering.">
</head>
<body>
<div id="container">
<main class="resume-sheet">
<nav class="resume-nav"><a href="/">← Portfolio</a><a href="/card/jacobford_resume.pdf">Download PDF ↓</a></nav>
<header class="resume-heading">
<p class="work-kicker">Résumé</p>
<h1>Jacob Ford</h1>
<p class="resume-subtitle"><?= e($data['headline']) ?></p>
<p class="resume-contact"><a href="https://jacobford.com">jacobford.com</a> · <a href="mailto:j@cobford.com">j@cobford.com</a></p>
<p class="resume-summary"><?= e($data['summary']) ?></p>
</header>
<?php foreach ($data['sections'] as $section): ?>
<section class="resume-section">
<h2><?= e($section['heading']) ?></h2>
<?php foreach ($section['entries'] as $entry): ?>
<article class="resume-entry">
<?php if ($entry['title']): ?><h3><?= e($entry['title']) ?></h3><?php endif; ?>
<?php if ($entry['role'] || $entry['date']): ?><div class="resume-role"><span><?= e($entry['role']) ?></span><span><?= e($entry['date']) ?></span></div><?php endif; ?>
<?php if ($entry['description']): ?><p><?= e($entry['description']) ?></p><?php endif; ?>
</article>
<?php endforeach; ?>
</section>
<?php endforeach; ?>
</main>
</div>
</body>
</html>
