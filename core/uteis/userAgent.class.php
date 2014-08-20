<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/

	/*								14/05/2014
	*
	* USER AGENTS USADO SPARA TESTES
	
		#Internet Explorer
		11 = Mozilla/5.0 (Windows NT 6.3; WOW64; Trident/7.0; .NET4.0E; .NET4.0C; .NET CLR 3.5.30729; .NET CLR 2.0.50727; .NET CLR 3.0.30729; InfoPath.3; rv:11.0) like Gecko
		10 = Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.2; Trident/6.0)
		9 = Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.1; Trident/5.0)
		8 = Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1; Trident/4.0)
		7 = Mozilla/4.0 (compatible; MSIE 7.0; Windows NT 6.0)
		6 = Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1)
		
		#Chrome
		34 = Mozilla/5.0 (Windows NT 6.3; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/34.0.1847.131 Safari/537.36
		24 = Mozilla/5.0 (Windows NT 6.2; WOW64) AppleWebKit/537.14 (KHTML, like Gecko) Chrome/24.0.1292.0 Safari/537.14
	
		#Firefox
		29 = Mozilla/5.0 (Windows NT 6.3; WOW64; rv:29.0) Gecko/20100101 Firefox/29.0
		9 = Mozilla/5.0 (Windows x86; rv:19.0) Gecko/20100101 Firefox/19.0
		
		#Safari
		5.1 = Mozilla/5.0 (Macintosh; Intel Mac OS X 10_6_8) AppleWebKit/537.13+ (KHTML, like Gecko) Version/5.1.7 Safari/534.57.2
		4.1 = Mozilla/5.0 (Macintosh; U; PPC Mac OS X 10_4_11; nl-nl) AppleWebKit/533.16 (KHTML, like Gecko) Version/4.1
		
		#Safari iPhone
		NÃO SEI SE E SAFARI = Mozilla/5.0 (iPhone; CPU iPhone OS 7_1 like Mac OS X) AppleWebKit/537.51.2 (KHTML, like Gecko) Mobile/11D169 [FBAN/FBIOS;FBAV/9.0.0.25.31;FBBV/2102024;FBDV/iPhone3,1;FBMD/iPhone;FBSN/iPhone OS;FBSV/7.1;FBSS/2; FBCR/TIM;FBID/phone;FBLC/pt_BR;FBOP/5]
		7 = Mozilla/5.0 (iPhone; CPU iPhone OS 7_1 like Mac OS X) AppleWebKit/537.51.2 (KHTML, like Gecko) Version/7.0 Mobile/11D169 Safari/9537.53
		
		#Safari iPad
		Mozilla/5.0 (iPad; U; CPU OS OS 3_2 like Mac OS X; en-us) AppleWebKit/531.21.10 (KHTML, like Gecko) Version/4.0.4 Mobile/7B367 Safari/531.21.10
		Mozilla/5.0 (iPad; U; CPU OS 4_3_5 like Mac OS X; en-us) AppleWebKit/533.17.9 (KHTML, like Gecko) Version/5.0.2 Mobile/8L1 Safari/6533.18.5
		
		#Opera
		12 = Opera/9.80 (Windows NT 6.0) Presto/2.12.388 Version/12.14
		10 = Opera/9.80 (X11; Linux x86_64; U; en) Presto/2.2.15 Version/10.00
		
		#Android
		Android CHROME 34 = Mozilla/5.0 (Linux; Android 4.4.2; GT-I9505 Build/KOT49H) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/34.0.1847.114 Mobile Safari/537.36
		Android Firefox 29 = Mozilla/5.0 (Android; Mobile; rv:29.0) Gecko/29.0 Firefox/29.0
		Android 4.4.2 V1.5Mozilla/5.0 (Linux; Android 4.4.2; pt-br; SAMSUNG GT-I9505 Build/KOT49H) AppleWebKit/537.36 (KHTML, like Gecko) Version/1.5 Chrome/28.0.1500.94 Mobile Safari/537.36
		
		#Opera mobi
		12 = Opera/9.80 (S60; SymbOS; Opera Mobi/SYB-1204232256; U; pt-BR) Presto/2.10.254 Version/12.00
		
		#BlackBerry
		7 = Mozilla/5.0 (BlackBerry; U; BlackBerry 9900; en) AppleWebKit/534.11+ (KHTML, like Gecko) Version/7.1.0.346 Mobile Safari/534.11+
		5 = Mozilla/5.0 (BlackBerry; U; BlackBerry 9700; pt) AppleWebKit/534.8+ (KHTML, like Gecko) Version/6.0.0.546 Mobile Safari/534.8+
	*
	* @expl: (* = must have)
	
		#PARA VALIDAR UM UA
		$ua = new \core\userAgent('Mozilla/5.0 (iPhone; CPU iPhone OS 7_1 like Mac OS X) AppleWebKit/537.51.2 (KHTML, like Gecko) Mobile/11D169 [FBAN/FBIOS;FBAV/9.0.0.25.31;FBBV/2102024;FBDV/iPhone3,1;FBMD/iPhone;FBSN/iPhone OS;FBSV/7.1;FBSS/2; FBCR/TIM;FBID/phone;FBLC/pt_BR;FBOP/5]');
		echo '<br />';
		echo $ua->getBrowser().'<br />';
		echo $ua->getVersion().'<br />';
		echo $ua->getFullVersion().'<br />';
		echo $ua->getOpSystem().'<br />';
		var_dump($ua->isMobile());
		echo '<br />';
		var_dump($ua->is64());
		
		#PARA VALIDAR O UA DO CLIENTE ($_SERVER['HTTP_USER_AGENT'])
		$ua = new \core\userAgent;
		echo '<br />';
		echo $ua->getBrowser().'<br />';
		echo $ua->getVersion().'<br />';
		echo $ua->getFullVersion().'<br />';
		echo $ua->getOpSystem().'<br />';
		var_dump($ua->isMobile());
		echo '<br />';
		var_dump($ua->is64());
		
		//VERSÃO JS (EM DESENVOLVIMENTO!!)
		
		//Detectar browser v1 MCB
		(function(){
		
			// window.navigator.userAgent 
			// Internet Explorer
			//  ie11 = Mozilla/5.0 (Windows NT 6.3; WOW64; Trident/7.0; .NET4.0E; .NET4.0C; .NET CLR 3.5.30729; .NET CLR 2.0.50727; .NET CLR 3.0.30729; InfoPath.3; rv:11.0) like Gecko
			//  ie10 = Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.2; Trident/6.0)
			//  ie9 = Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.1; Trident/5.0)
			//  ie8 = Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1; Trident/4.0)
			//  ie7 = Mozilla/4.0 (compatible; MSIE 7.0; Windows NT 6.0)
			//  ie6 = Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1)
			// Chrome
			// chrome34 = Mozilla/5.0 (Windows NT 6.3; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/34.0.1847.131 Safari/537.36
			//  Firefox
			// firefox29 = Mozilla/5.0 (Windows NT 6.3; WOW64; rv:29.0) Gecko/20100101 Firefox/29.0
		
			detectedBrowser ={};
			detectedBrowser.browser = 'undefined';
			detectedBrowser.version = 'undefined';

			detectedBrowser.ua = window.navigator.userAgent;
		
			// INTERNET EXPLORER
			if(detectedBrowser.ua.toLowerCase().indexOf('msie') > 0 || detectedBrowser.ua.toLowerCase().indexOf('trident/')) {

				detectedBrowser.browser = 'ie';
				// ATE v11
				var version = detectedBrowser.ua.match(/msie [\d]+/i);
				detectedBrowser.version = version != null ? parseInt(version[0].substr(5)) : 'undefined';
				
				// Versão 11
				if(version == null){
				
					var version = detectedBrowser.ua.match(/rv:[\d]+/i);
					detectedBrowser.version = version != null ? parseInt(version[0].substr(3)) : 'undefined';
				}
			}
			
			// CHROME
			if(detectedBrowser.ua.toLowerCase().indexOf('chrome') > 0){

				var version = window.navigator.appVersion.match(/Chrome\/[\d]+/);
				detectedBrowser.version = version != null ? parseInt(version[0].substr(7)) : 'undefined';
				detectedBrowser.browser = 'chrome';
				return;
			}
			
			// FIREFOX
			if(detectedBrowser.ua.toLowerCase().indexOf('firefox') > 0){

				var version = detectedBrowser.ua.match(/firefox\/[\d]+/i);
				detectedBrowser.version = version != null ? parseInt(version[0].substr(8)) : 'undefined';
				detectedBrowser.browser = 'firefox';
				return;
			}
		})();

	*/
	
	class userAgent{
	
		private $browser;
		private $version;
		private $ullVersion;
		private $system;
		private $mobile;
		private $s64;
	
		public function __construct($ua = NULL){
		
			$ua = !$ua ? $_SERVER['HTTP_USER_AGENT'] : $ua;
			
			$this->browser = 'UNKNOW';
			$this->version = 'UNKNOW';
			$this->fullVersion = 'UNKOW';
			$this->system = 'UNKNOW';
			$this->mobile = FALSE;
			$this->s64 = FALSE;
			
			//browsers
			$browser = preg_match('/(chrome)\/([\d]+[\.\d]*)|(firefox)\/([\d]+[\.\d]*)|(msie) ([\d]+[\.\d]*)|(trident).*rv:([\d]+[\.\d]*)|(opera).*version\/([\d]+[\.\d]*)|(android).*version\/([\d]+[\.\d]*)|(blackberry).*version\/([\d]+[\.\d]*)|(version)\/([\d]+[\.\d]*).*safari/i', $ua, $matchs);	
			
			if($browser == 1){
			
				for($i = 1; $i < count($matchs); $i++){
				
					if($matchs[$i] == NULL) continue;
					
					$search = ['MSIE', 'Trident', 'Version'];
					$replace = ['Internet Explorer', 'Internet Explorer', 'Safari'];
					$this->browser = str_replace($search, $replace, $matchs[$i]);
					if(!isset($matchs[$i + 1])) break;
					
					$this->version = intval($matchs[$i + 1]);
					$this->fullVersion = $matchs[$i + 1];
					break;
				}
			}
			
			//system
			$sytem = preg_match('/Windows NT 6.3|Windows NT 6.2|Windows NT 6.1|windows|Mac OS X [\d]+[_\d]*|android [\d]+[\.\d]*|android|iphone|ipad|symb|BlackBerry [\d]+/i', $ua, $systMatches);
			$system = $sytem == 1 ? $systMatches[0] : 'UNKNOW';
			
			//se for ios
			if($system == 'iPhone' || $system == 'iPad'){

				$os = preg_match('/OS [\d]+[_\d]*/', $ua, $osMatchs);
				$system = $system.$osMatchs[0];
				
				if($this->browser == 'UNKNOW') $this->browser = 'Safari';
			}
			
			$search = ['Windows NT 6.3', 'Windows NT 6.2', 'Windows NT 6.1', 'Windows NT 6.0', 'Windows NT 5.1', 'iPhoneOS', 'iPadOS', 'Symb'];
			$replace = ['Windows 8.1', 'Windows 8', 'Windows 7', 'Windows Vista', 'Windows XP', 'iPhone iOS', 'iPad iOS', 'Symbian OS'];
			$this->system = str_replace($search, $replace, $system);
			
			//mobile
			$this->mobile = preg_match('/mobile|mini|mobi|android|iphone|ipad|ipod/i', $ua) == 1 ? TRUE : FALSE;

			//Architectur
			$this->s64 = preg_match('/WOW64/i', $ua) == 1 ? TRUE : FALSE;
		}
		
		public function getBrowser(){
		
			return $this->browser;
		}
	
		public function getVersion(){
		
			return $this->version;
		}
		
		public function getFullVersion(){
		
			return $this->fullVersion;
		}
		
		public function getOpSystem(){
		
			return $this->system;
		}
	
		public function isMobile(){
		
			return $this->mobile;
		}
	
		public function is64(){
		
			return $this->s64;
		}
	}