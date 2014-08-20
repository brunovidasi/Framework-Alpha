<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/

	/*
	* @expl:
	* $pagecontroller = new pagecontroller($quantos = 0, $anzahlresults = 0, $link = '', $get = 'page', $anker = '')
	*												//Quantos resultatos ecisten padrão = 0
	*												//Quantos resultados po pagina padrão = 0
	*												//O link para direcionar as paginas padrão = ''
	*												//O nome da varivel GET padrão = 'page'
	*												//Se ouver um anker expl = '#aqui'
	*												
	* $pagecontroller->doPagecontroller();		//Retorna um echo com o <ul class="pagination">
	* $pagecontroller->doLimitresult();				//Retorna um limit para querys expl; 0, 10
	*
	*
	*
	* $quantos = 'SELECT COUNT(*) FROM blabla';
	*
	* $pagecontroller = new pagecontroller($quantos, 10, self.php, 'pagina', '#aqui');
	*
	* $query = SELECT
	*				nome,
	*				email,
	*				tel
	*			FROM
	*				blabla
	*			ORDER BY
	*				nome
	*			DESC LIMIT
	*				'.$pagecontroller->doLimitresult();
	*			
	* 
	* <div>
	* 	<?php $pagecontroller->doPagecontroller()?>
	* </div>
	*
	*
	*/
	

	class pagecontroller{

		private  $pagecontroller = '&nbsp;';
		private $limitresult;
		
		public function doPagecontroller(){
		
			return $this->pagecontroller;
		}
		
		public function doLimitresult(){
		
			return $this->limitresult;
		}

		public function createPagecontroller($quantos = 0, $anzahlresults = 0, $link = '', $get = 'page', $anker = ''){
		
			if(!isset($_GET[$get])){
			
				$_GET[$get] = NULL;
			}
			
			$_get = $_GET[$get];

			$pages = ceil($quantos / $anzahlresults);

			if($pages >= 2){	
			
				//$_get überprüfen
				if($_get == NULL){
					
					$_get = 1;
				}
				if($_get > $pages){
				
					$_get = $pages;
				}
				if($_get < 1){
				
					$_get = 1;
				}
				
				//Hier wird die limits für pagecontroller ermiltelt
				switch($_get){
				
					case $pages <= 3:
						$pri = 1;
						$ult = $pages;
					break;
					case $_get == 1:
						$pri = 1;
						$ult = 3;
					break;
					case $_get == $pages:
						$pri = $_get -2;
						$ult = $pages;
					break;
					case $_get != 1 && $_get != $pages:
						$pri = $_get - 1;
						$ult = $_get + 1;
				}
				
				$this->pagecontroller = '<ul class="pagination">';
				
				//linke pfeil
				if($_get > 1){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get - 1).$anker.'">&laquo;</a></li>';
				}else{
				
					$this->pagecontroller .= '<li class="active"><a>&laquo;</a></li>';
				}

				//erste seite
				if($pages > 3 && $_get > 2){
					$this->pagecontroller .= '<li><a href="'.$link.$get.'=1'.$anker.'">&lt;</a></li>';
				}
				//-50 linke button
				if($_get > 51){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get - 50).$anker.'">'. ($_get - 50) .'</a></li>';
				}
				
				//-10 linke button
				if($_get > 11){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get - 10).$anker.'">'. ($_get - 10) .'</a></li>';
				}

				//miete bereich
					while($pri <= $ult){
					
						$this->pagecontroller .='<li';
						
						if($_get == $pri) {
						
							$this->pagecontroller .= ' class="active"><a>'.$pri.'</a></li>';
						}else{
							$this->pagecontroller .= '><a href="'.$link.$get.'='.$pri.$anker.'">'.$pri.'</a></li>';
						}
						$pri++;
					}
				
				//+10 linke button
				if($pages - $_get > 11){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get + 10).$anker.'">'. ($_get + 10) .'</a></li>';
				}
				
				//+50 linke button
				if($pages - $_get >= 51){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get + 50).$anker.'">'. ($_get + 50) .'</a></li>';
				}
				
				//letzte seite
				if($pages > 3 && $_get + 1 < $pages){
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.$pages.$anker.'">&gt;</a></li>';
				}

				//reche pfeil
				if($_get < $pages){
				
					$this->pagecontroller .= '<li><a href="'.$link.$get.'='.($_get + 1).$anker.'">&raquo;</a></li>';
				}else{
				
					$this->pagecontroller .= '<li class="active"><a>&raquo;</a></li>';
				}

				$this->limitresult = ' LIMIT '. ($_get - 1) * $anzahlresults. ', '.$anzahlresults;
	
			}else{
			
				//fals nur eine seite
				$this->limitresult = ' LIMIT 0, '. $anzahlresults;
			}
		}
	}