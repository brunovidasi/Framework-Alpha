<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 1.0
					
	******************************************************************************************/

	class simpleCaptcha{
	
		public function __construct(){

			if(!isset($_GET['captcha'])) return;
			
			session_start();
			
			$arr = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'L', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'X', 'Y', 'Z'];
			shuffle($arr);
			$_SESSION['captcha'] =	$arr[0].$arr[1].$arr[2].$arr[3].$arr[4];
			
			$im = imagecreatetruecolor(60, 24);
			$bg = imagecolorallocate($im, 175, 175, 175);
			$fg = imagecolorallocate($im, 255, 255, 255);
			imagefill($im, 0, 0, $bg);
			imagestring($im, 5, 5, 5,  $_SESSION['captcha'], $fg);
			header("Cache-Control: no-cache, must-revalidate");
			header('Content-type: image/png');
			imagepng($im);
			imagedestroy($im);
		}
		
		public static function validate($captcha = NULL){
		
			$captcha = isset($_POST['captcha']) ? trim(strtolower(htmlspecialchars($_POST['captcha']))) : strtolower($captcha);
			if(!$captcha) return FALSE;
		
			if(strtolower($_SESSION['captcha']) == $captcha) return TRUE;
			
			return false;
		}
	}
	
	new simpleCaptcha;
	