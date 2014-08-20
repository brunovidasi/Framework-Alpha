<?php
	namespace core;
	/******************************************************************************************
	
	@category									CORE
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 3.0
					
	******************************************************************************************/
	class appInit{
	
		public function __construct(){
		
			require_once('core/core.inc.php');

			if(defined('ERR_REPORTING')){
				switch(ERR_REPORTING){
				
					case 'dev': error_reporting(E_ALL);
					break;
					default: error_reporting(0);
				}
			}else{
			
				error_reporting(0);
			}
			
			date_default_timezone_set(TIME_ZONE);

			require_once(DIR.'core/library/exception.class.php');
			set_error_handler('\core\exception::exception');
			
			require_once(DIR.'core/library/autoload.class.php');
			\spl_autoload_register('\core\autoload::standart');
			
			// ATIVANDO SESSION (PADRÃO, NÃO OBR);
			\core\sess::start();
			
			// VIEW
			$view = isset($_GET['view']) && file_exists(DIR.'controllers/'.$_GET['view'].'.ctrl.php') ? $_GET['view'] : 'default';
			include(DIR.'controllers/'.$view.'.ctrl.php');
		}	
	}