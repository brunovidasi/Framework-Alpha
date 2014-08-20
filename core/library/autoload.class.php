<?php
	namespace core;
	
	/******************************************************************************************
	
	@category									CORE
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 1.5
					
	******************************************************************************************/
	
	class autoload{
	
		static $counter = 0;
		public static function counterAdd(){
			
			self::$counter++;
		}
		public static function standart($class){

			// self::counterAdd();
			
			// if(self::$counter == 4){
				// echo $class;
				// die();
			// }
			
			$path_arr = explode('\\', $class);

			switch($path_arr[0]){
			
				case 'core': $path = DIR. 'core/library/'. $path_arr[1]. '.class.php';
				break;
				
				case 'uteis': $path = DIR. 'core/uteis/'. $path_arr[1]. '.class.php';
				break;
				
				default: $path = DIR. 'applib/'. $path_arr[1]. '.class.php';
			}

			if(file_exists($path)){

				require_once($path);
			}else{

				$errorcode = NULL;
				$text = 'SPL AUTOLOAD - Documento não foi encontrado em: '. $class;
				$file = __FILE__;
				$line = NULL;
				\core\exception::exception($errorcode, $text, $file, $line);
				return FALSE;
			}
		}
	}