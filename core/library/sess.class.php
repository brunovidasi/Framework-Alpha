<?php
	namespace core;
	
	/******************************************************************************************
	
	@category									CORE
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 3.0
					
	******************************************************************************************/
	
	class sess {
	
		private static $started = FALSE;

		// START DE SESSION
		public static function start(){

			if(self::$started == FALSE){
				session_start();
				self::$started = TRUE;
			}
		}
		
		// ADICIONAR UM VALOR ['key' => valor]
		public static function set($key, $val){
		
			if(is_array($val)){
			
				foreach($val as $k => $v){
				
					$_SESSION[SESSION_PREFIX][$key][$k] = $v;
				}
				
				return;
			}

			$_SESSION[SESSION_PREFIX][$key] = $val;
			return;				
		}

		// Obter um valor e remover
		public static function pull($key){

			$val = $_SESSION[SESSION_PREFIX][$key];
			unset($_SESSION[SESSION_PREFIX][$key]);
			return $val;
		}

		// Obter um valor
		public static function get($key){

			if(isset($_SESSION[SESSION_PREFIX][$key]))	return $_SESSION[SESSION_PREFIX][$key];
			else return false;
		}
		
		// DESTROI
		public static function destroy(){

			if(self::$started == FALSE) return;
			
			session_unset();
			session_destroy();
			self::$started = FALSE;
		}
		
		// VERIFICAÇÃO
		public static function status(){
		
			return self::$started;
		}
	}