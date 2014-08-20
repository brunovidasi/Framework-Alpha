<?php
	namespace base;
	require_once('core/library/appInit.class.php');
	new \core\appInit;
	
	$tel = 'abcdefg';
	
	$tel = \uteis\validate::validate('/^abcd/', $tel);
	
	var_dump($tel);
	
	$ctrl = new controller;
	$ctrl->display();