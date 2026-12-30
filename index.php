<!DOCTYPE html>
<?php
	require_once(__DIR__ . "/php/functions.php");
	$pageClass = "index";
	$title = "The Portfolio of Jacob Ford";
?>
<html>
<head>
<?php htmlhead($pageClass, $title); ?>
	<link rel="stylesheet" href="/css/recent-work.css">
	<meta name="Description" content="Not the football player">
	<link rel="me" href="https://merveilles.town/@unitof">
	<link rel="me" href="https://thelife.boats/@unitof">
</head>
<body>
<div id="container">
<?php htmlheader($pageClass) ?>
<?php require __DIR__ . "/php/recent-work.php"; ?>
	<div id="stripestack">
<?php htmlindexstrip("deathstrip", "Death Strip: A Map of Berlin &amp; Time", "", "jpg"); ?>
<?php htmlindexstrip("tomographictopography", "Tomographic Topography", "", "jpg"); ?>
<?php htmlindexstrip("urbandemocracylab", "Civic Engagement Posters", "for the Urban Democracy Lab", "png"); ?>
<?php htmlindexstrip("doesmennonitematter", "Does Mennonite Matter?", "for the Franconia Conference", "jpg"); ?>
<?php htmlindexstrip("gallatinfacultyshow", "Gallatin Faculty Show", "for the Gallatin Galleries", "jpg"); ?>
<?php htmlindexstrip("violet100", "Violet 100: The NYU Spirit Week", "for the NYU Student Senators Council", "jpg"); ?>
	</div>
<?php htmlfooter($pageClass); ?>
</div>
</body>
</html>
