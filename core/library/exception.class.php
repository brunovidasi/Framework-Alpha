<?php
	namespace core;
	/******************************************************************************************
	
	@category									CORE
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/
	/*
	* @expl: (* = must have)

		RUNTIME
		try{
			? <- error
			throw new \exception('MYSQLI CLASS - Não foi possivel connectar com banco de dados: ' .$this->connect_error);
		}catch(\exception $e){

			$errorcode = $e->getCode();
			$text = $e->getMessage();
			$file = $e->getFile();
			$line = $e->getLine();
			\core\exception::exception($errorcode, $text, $file, $line);
		}
		
		NORMAL			

			$text = 'TAL CLASS - SEU ERRO;
			\core\exception::exception('', $text, __FILE__);
		
	*
	*/

	
	class exception{
	
		public static function exception($errorcode = NULL, $text = NULL, $file = NULL, $line = NULL){
		
			if(preg_match('/unlink/', $text) == 1) return;
			if(!defined('ERR_REPORTING')) return;
			
			switch ($errorcode) {

				case E_USER_ERROR:
					$title = 'YOU ERROR';
					break;

				case E_USER_WARNING:
					$title = 'WARNING';
					break;

				case E_USER_NOTICE:
					$title = 'NOTICE';
					break;

				default:
					$title = "ERROR";
					break;
			}
			
			$info = PHP_VERSION;
			
$log = <<<EOT

$info - $title
$errorcode
$file -> Line: $line
$text
--------------------------------------------------------------------
EOT;

$html = <<<EOT
	<div style="position:absolute;top:20;left:20;z-index:1000;background-color:#DDDDDD;padding:20px;border:3px solid #000000;color:#333333;font-family: Helvetica, Arial, Sans-Serif;border-radius:4px;">
		$file<br />
		<br />
		<span>$title</span> - code: $errorcode<br />
		$text<br />
		<br />
		Line: $line<br/>
		<br />
		<span style="font-size:10px;">PHP: $info</span><br />
	</div>
EOT;

			if(ERR_REPORTING == 'dev') echo $html;
			else file_put_contents(DIR.'logs/log.txt', $log, FILE_APPEND);
			die();
		}
	}