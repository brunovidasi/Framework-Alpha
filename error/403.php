<?php
	namespace base;
	require_once('../core/core.inc.php');
	
	$BASE = BASE;

	$eot = <<<EOT
<!DOCTYPE html>
<html>
<head>
	<title>Forbidden</title>
	<style type="text/css">
	#logo{position:absolute;top:0;left:0;width:100px;height:100px;background-image:url('{$BASE}error/images/forbidden.jpg');background-repeat:repeat}#titel{margin:20px 0 0 120px;font-size:1.5em;color:red}#text{margin:20px 0 0 120px;font-size:1em}
	</style>
</head>
<body>
	<div id="logo"></div>
	<div id="titel">ERRO 403</div>
	<div id="text">Voc&ecirc; n&atilde;o tem acesso ao servidor</div>
</body>
</html>
EOT;

	echo $eot;
