<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 3.0
					
	******************************************************************************************/

	/*
	*
	* @category										STRING
	* @author										Original Author <mauruco@gmail.com>
	* @copyright									2012 Mauro Cavalcanti Brizida
	* @version										Release: 1.0
	* @last modify									20/02/2013
	* @extendet classes
	* @linked classes
	* @linked files									
	*
	*
	*
	* CONTROLLE NOVAS FUNÇÕES PARA INPUTS, CPF, CNPJ e DATA
	*/
	
	class validate{
	
		public static function validate($regx, $str, $call = FALSE, $strip_tags = TRUE, $htmlspecialchars = TRUE){
		
			$str = trim($str);
			$str = $strip_tags ? strip_tags($str) : $str;
			$str = $htmlspecialchars ? htmlspecialchars($str) : $str;

			preg_match($regx, $str, $matches);
			
			if(isset($matches[0]) && $call) return $call($matches[0]);
			
			if(isset($matches[0])) return $matches[0];
			
			return false;
		
		}
		
		public static function checkEmail($post){
		
			if(!empty($post) && strpos($post, '@') != false && strpos($post, '.') != false && strlen($post) > 6){
			
				$output = trim($post);
				return $output;
				
			}else{
			
				return false;
			}
		}
		
		
		public static function checkData($datamasked, $maskara = '/'){
		
			$data = explode($maskara, $datamasked);
			
			for($i = 0; $i < 3; $i++){
				
				if(!$data[$i] || !is_numeric($data[$i])) return false;
			}
			
			$timestamp = mktime(0, 0, 0, $data[1], $data[0], $data[2]);
			
			if($data[0] > 31 || $data[0] < 1 || $data[1] > 12 || $data[1] < 1 || strlen($data[2]) != 4) return false;
			
			if($timestamp != false && $timestamp != -1){
			
				return $timestamp;
			}else{
			
				return false;
			}
		}
		
		public static function checkCep($cepmasked){
			
			if(!isset($cepmasked) || $cepmasked == '00000-000'){
			
				return false;
			}

			$cep = explode('-', $cepmasked);
				
			if(!isset($cep[0]) || !isset($cep[1])){
			
				return false;
			}
				
			if(!is_numeric($cep[0]) || !is_numeric($cep[1])){
			
				return false;
			}
			
			return $cepmasked;
		}
		
		public static function checkCnpj($cnpjmasked){

			$cnpj_len = strlen($cnpjmasked);
			
			if ($cnpj_len < 18 || $cnpj_len > 18) return false;

			$soma1 = 	($cnpjmasked[0] * 5) +
						($cnpjmasked[1] * 4) + 
						($cnpjmasked[3] * 3) + 
						($cnpjmasked[4] * 2) + 
						($cnpjmasked[5] * 9) + 
						($cnpjmasked[7] * 8) + 
						($cnpjmasked[8] * 7) + 
						($cnpjmasked[9] * 6) + 
						($cnpjmasked[11] * 5) + 
						($cnpjmasked[12] * 4) + 
						($cnpjmasked[13] * 3) + 
						($cnpjmasked[14] * 2);

			$resto = $soma1 % 11; 
			$digito1 = $resto < 2 ? 0 : 11 - $resto; 
			
			$soma2 = 	($cnpjmasked[0] * 6) + 
						($cnpjmasked[1] * 5) + 
						($cnpjmasked[3] * 4) + 
						($cnpjmasked[4] * 3) + 
						($cnpjmasked[5] * 2) + 
						($cnpjmasked[7] * 9) + 
						($cnpjmasked[8] * 8) + 
						($cnpjmasked[9] * 7) + 
						($cnpjmasked[11] * 6) + 
						($cnpjmasked[12] * 5) + 
						($cnpjmasked[13] * 4) + 
						($cnpjmasked[14] * 3) + 
						($cnpjmasked[16] * 2);
				
			$resto = $soma2 % 11;
			$digito2 = $resto < 2 ? 0 : 11 - $resto; 

			if($cnpjmasked[16] == $digito1 && $cnpjmasked[17] == $digito2){
			
				$cnpj =		$cnpjmasked[0]
							.$cnpjmasked[1]
							.$cnpjmasked[3]
							.$cnpjmasked[4]
							.$cnpjmasked[5]
							.$cnpjmasked[7]
							.$cnpjmasked[8]
							.$cnpjmasked[9]
							.$cnpjmasked[11]
							.$cnpjmasked[12]
							.$cnpjmasked[13]
							.$cnpjmasked[14]
							.$cnpjmasked[16]
							.$cnpjmasked[17];
							
				return $cnpj;

			}else{
			
				return false;
			}
		}
		
		public static function checkCpf($cpfmasked) {
			
			//retirar ponto e risco
			$suchmuster = array();
			$suchmuster[0] = '/\./';
			$suchmuster[1] = '/-/';

			$ersetzungen = array();
			$ersetzungen[1] = '';
			$ersetzungen[0] = '';

			$cpf = preg_replace($suchmuster, $ersetzungen, $cpfmasked);
			// verifica se e numerico
			if(!is_numeric($cpf)){
			
				return false;
			}
			
			if (	strlen($cpf) != 11 || 
					$cpf == '00000000000' || 
					$cpf == '11111111111' || 
					$cpf == '22222222222' || 
					$cpf == '33333333333' || 
					$cpf == '44444444444' || 
					$cpf == '55555555555' || 
					$cpf == '66666666666' || 
					$cpf == '77777777777' || 
					$cpf == '88888888888' || 
					$cpf == '99999999999'
				){
			
				return false;
			}
			
			
			//PEGA O DIGITO VERIFIACADOR
			$dv_informado = substr($cpf, 9,2);

			for($i=0; $i<=8; $i++){
			
				$digito[$i] = substr($cpf, $i,1);
			}

			//CALCULA O VALOR DO 10º DIGITO DE VERIFICAÇÂO
			$posicao = 10;
			$soma = 0;

			for($i=0; $i<=8; $i++){
			
				$soma = $soma + $digito[$i] * $posicao;
				$posicao = $posicao - 1;
			}

			$digito[9] = $soma % 11;

			if($digito[9] < 2){
			
				$digito[9] = 0;
			} else {
			
				$digito[9] = 11 - $digito[9];
			}

			//CALCULA O VALOR DO 11º DIGITO DE VERIFICAÇÃO
			$posicao = 11;
			$soma = 0;

			for ($i=0; $i<=9; $i++){
			
				$soma = $soma + $digito[$i] * $posicao;
				$posicao = $posicao - 1;
			}

			$digito[10] = $soma % 11;

			if ($digito[10] < 2){
			
				$digito[10] = 0;
			}else {
			
				$digito[10] = 11 - $digito[10];
			}

			//VERIFICA SE O DV CALCULADO É IGUAL AO INFORMADO
			$dv = $digito[9] * 10 + $digito[10];
			
			if ($dv != $dv_informado){
			
				return false;
			}

			return $cpf;
		}
		
		public static function datetimeToDate($datetime){
		
			if(strlen($datetime) < 10) return FALSE;
			
			$dia1 = $datetime[8].$datetime[9];
			$dia = is_numeric($dia1) && $dia1 < 32 ? $dia1 : FALSE;
			
			$mes1 = $datetime[5].$datetime[6];
			$mes = is_numeric($mes1) && $mes1 < 13 ? $mes1 : FALSE;
			
			$ano1 = $datetime[0].$datetime[1].$datetime[2].$datetime[3];
			$ano = is_numeric($ano1) && $ano1 > 1900 ? $ano1 : FALSE;
			
			if(!$dia || !$mes || !$ano) return '00/00/0000';
			
			$date = $dia.'/'.$mes.'/'.$ano;
			
			return $date;
		}
		
		public static function dateToDatetime($date, $sec = FALSE){

			if(strlen($date) < 10) return FALSE;
		
			$dia1 = $date[0].$date[1];
			$dia = is_numeric($dia1) && $dia1 < 32 ? $dia1 : FALSE;
			
			$mes1 = $date[3].$date[4];
			$mes = is_numeric($mes1) && $mes1 < 13 ? $mes1 : FALSE;
			
			$ano1 = $date[6].$date[7].$date[8].$date[9];
			$ano = is_numeric($ano1) ? $ano1 : FALSE;
			
			if(!$dia || !$mes || !$ano) return FALSE;
			
			if($sec) $datetime = $ano.'-'.$mes.'-'.$dia.date(' H:i:s', time());
			else $datetime = $ano.'-'.$mes.'-'.$dia.' 00:00:00';
			
			return $datetime;
		}
	}