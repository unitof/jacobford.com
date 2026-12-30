<!DOCTYPE html>
<?php
	require_once(__DIR__ . "/../php/functions.php");
	$pageClass = "card";
	$title = "Take My Card";
?>
<html>
<head>
<?php htmlhead($pageClass, $title); ?>
	<meta name="Description" content="The business card of Jacob Ford, Designer of Things.">
</head>
<body ontouchstart>
<div id="container">
<?php htmlheader($pageClass) ?>
	<section class="card-holder">
		<div id="card">
			<div class="card-face" id="front">
				<h3 class="name">Jacob Ford</h2>
				<h4 class="title">Designer&nbsp;<span class="lc">of</span> Things</h3>
			</div>
			<div class="card-face" id="back">
				<p class="contact email"><a class="hidden" href="mailto:&#x66;&#x6F;&#x72;&#x2E;&#x6A;&#x40;&#x63;&#x6F;&#x62;&#x66;&#x6F;&#x72;&#x64;&#x2E;&#x63;&#x6F;&#x6D;"><span style="display: none;">for.</span>j@cobford.com</a></p>
				<p class="contact phone">(<span class="three digits expand">best to <a href="mailto:&#x66;&#x6F;&#x72;&#x2E;&#x6A;&#x40;&#x63;&#x6F;&#x62;&#x66;&#x6F;&#x72;&#x64;&#x2E;&#x63;&#x6F;&#x6D;">email me</a> first</span>)<span class="subscribernumber digits contract"><span class="three digits">000</span>-<span class="four digits">0000</span></span></p>
			</div>
		</div>
	</section>
	<section class="action-pane">
		<a class="action" href="/resume/">View résumé</a>
		<a class="action" href="jacobford_resume.pdf">Download PDF</a>
	</section>
<?php htmlfooter($pageClass) ?>
</div>
<script type="text/javascript">
	var card = document.getElementById('card');
	function flipCard(event){
		if (event.target.nodeName.toLowerCase() == 'a') {
			event.stopPropagation();
		} else {
			card.classList.toggle('flipped');
		}
	}
	card.addEventListener('click', flipCard, true);
</script>
</body>
</html>
