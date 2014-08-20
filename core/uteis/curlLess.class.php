<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/

	/*
	* @expl: (* = must have)
	
		$opt['url'] = 'URL';							*
		$opt['data']['id'] = '1'; 						* - UMA VEZ NO MININO
		$opt['data']['nome'] = 'Mauro';	
		$opt['data']['etc'] = '...';
		
		$result = curlLess::send($opt);
		var_dump($result);							// STRING COM RESPOSTA
	*
	*/
	
	class curlLess{
	
		public static function send($opt){
	
			$url = isset($opt['url']) ? $opt['url'] : FALSE;
			$data = isset($opt['data']) && is_array($opt['data']) ? $opt['data'] : FALSE;
			$header = isset($opt['header']) ? $opt['header'] : 'Content-type: application/x-www-form-urlencoded; charset=ISO-8859-1'."\r\n";
			
			if(!$url || !$data){
			
				$text = 'CURLLESS CLASS - erro com url ou data';
				\core\exception::exception($errorcode, $text, __FILE__);
			}

			$options['http']['header'] = $header;
			$options['http']['method'] = 'POST';
			$options['http']['content'] = http_build_query($data);
			
			$context  = stream_context_create($options);
			$result = file_get_contents($url, FALSE, $context);
			return $result;

		}
	}