<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/

	
	class secret{
	
		public static function createSalt(){
		
			$char_arr = array('A','B','C','D','E','F','G','H','J','K','L','M','N','P','Q','R','S','T','U','W','V','X','Y','Z','@','#','$','!','?','1','2','3','4','5','6','7','8','9');
			shuffle($char_arr);
			$salt = $char_arr[0]. $char_arr[1]. $char_arr[2]. $char_arr[3]. $char_arr[4]. $char_arr[5];
		
			return $salt;
		}
		
		public static function password_hash($pass, $salt = NULL){
		
			return password_hash($pass.$salt, PASSWORD_DEFAULT);
		}
	
		public static function createHash($pass, $salt = NULL){
		
			return md5($pass. $salt);
		}

		//PARA CRIAÇÃO DE SENHA .htpasswd
		// echo 'username:'. crypt_apr1_md5('senha');
		public static function crypt_apr1_md5($pass){

			$salt = ['a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','1','2','3','4','5','6','7','8','9','0'];
			shuffle($salt);
			$salt = $salt[0].$salt[1].$salt[2].$salt[3];
		
			$len = strlen($pass);
			
			$text = $pass.'$apr1$'.$salt;
			
			$bin = pack("H32", md5($pass.$salt.$pass));
			
			for($i = $len; $i > 0; $i -= 16) { $text .= substr($bin, 0, min(16, $i)); }
			
			for($i = $len; $i > 0; $i >>= 1) { $text .= ($i & 1) ? chr(0) : $pass{0}; }
			
			$bin = pack("H32", md5($text));
			
			for($i = 0; $i < 1000; $i++){
			
				$new = ($i & 1) ? $pass : $bin;
				if ($i % 3) $new .= $salt;
				if ($i % 7) $new .= $pass;
				$new .= ($i & 1) ? $bin : $pass;
				$bin = pack("H32", md5($new));
			}
			
			$tmp = NULL;
			for ($i = 0; $i < 5; $i++){
			
				$k = $i + 6;
				$j = $i + 12;
				if ($j == 16) $j = 5;
				$tmp = $bin[$i].$bin[$k].$bin[$j].$tmp;
			}
			
			$tmp = chr(0).chr(0).$bin[11].$tmp;
			$tmp = strtr(strrev(substr(base64_encode($tmp), 2)),
			"ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/",
			"./0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz");
		 
			return "$"."apr1"."$".$salt."$".$tmp;
		}
	}