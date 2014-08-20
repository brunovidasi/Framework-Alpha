<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 3.0
					
	******************************************************************************************/
	
	
	class convert{
	
		public static function datetimeToDate($datetime, $hr = FALSE){
		
			if(strlen($datetime) < 10) return FALSE;
			
			$dia1 = $datetime[8].$datetime[9];
			$dia = is_numeric($dia1) && $dia1 < 32 ? $dia1 : FALSE;
			
			$mes1 = $datetime[5].$datetime[6];
			$mes = is_numeric($mes1) && $mes1 < 13 ? $mes1 : FALSE;
			
			$ano1 = $datetime[0].$datetime[1].$datetime[2].$datetime[3];
			$ano = is_numeric($ano1) && $ano1 > 1900 ? $ano1 : FALSE;
			
			$hour = explode(' ', $datetime);
			
			if(!$dia || !$mes || !$ano) return '00/00/0000 00:00:00';
			
			$date = $dia.'/'.$mes.'/'.$ano;
			$date = $hr ? $dia.'/'.$mes.'/'.$ano.' '.$hour[1] : $dia.'/'.$mes.'/'.$ano;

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