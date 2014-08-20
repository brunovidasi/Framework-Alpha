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
	* $dir = new dir;
	* $dir->setRoot('../controllers');					//Pasta Mãe aonde dever ser a procura
	* $dir->setDenyFolder(['images']);				//Subpastas proibidas	array() para nada proibido
	* $dir->setFileType(['php']);					//Type de files, array('*') para todos , array() para somente pastas
	*
	* $files = $dir->startSearch();						//Iniciar a procura
	*
	* $files == Array ( [dir] => Array (				//Devolve
	*									[0] => files/docs/ 
	*									[1] => files/fblogos/
	*									)
	*			Array ( [0] => Array (
	*									[file] => files/fblogos/index.fblogo.jpg
	*									[size] => 33556
	*									[filetime] => 1341927727
	*								  )
	*			Array ( [1] => Array (
	*									[file] => files/userfotos/default_user.png
	*									[size] => 7756
	*									[filetime] => 1341927324
	*								  )
	*			etc...
	*	
	*/
	
	class dir{
	
		private $root;
		private $deny_folder;
		private $file_type;
		public	$files;
		
		public function setRoot($value){
		
			$reverse = strrev($value);
			
			if($reverse[0] == '/'){
			
				$value = substr($value, 0, -1);
			}
		
			if(is_readable($value)){
			
				$this->root = $value;
			}else{

				$text = 'Não foi possivel ler setRoot!';
				\core\exception::exception('', $text, __FILE__);
			}
		}
	
		public function setDenyFolder($value){
			
			if(is_array($value)){
			
				$this->deny_folder = $value;
			}else{

				$text = 'setDenyFolder não e um Array!';
				\core\exception::exception('', $text, __FILE__);
			}
		}
	
		public function setFileType($value){
		
			if(is_array($value)){
			
				$this->file_type = $value;
			}else{
			
				$text = 'setFileType não e um Array!';
				\core\exception::exception('', $text, __FILE__);
			}
		}
	
		public function startSearch(){
		
			$this->doNavigate();
			if(count($this->files) > 0){
			
				return $this->files;
			}else{
			
				return false;
			}
		}
		
		private function checkFolder($value){
			
			$folder = array_reverse(explode('/', $value));
			foreach($this->deny_folder as $wert){
		
				if($folder[0] == $wert){
			
					return true;
				}
			}
		}
		
		private function doNavigate(){
		
			$result = [];
			
			$handle = opendir($this->root);
			
			while($found = readdir($handle)){
			
				if ($found != '.' && $found != '..'){
				
					$result[] = $this->root.'/'.$found;
				}
			}
			closedir($handle);

			if(count($result) > 0){
			
				//sortiando o array alphabeticamente
				natcasesort($result);
			
				foreach($result as $wert){

					$isdir = is_dir($wert);
					
					if($isdir == true){
					
						$check_folder = $this->checkFolder($wert);
						
						//se ouver uma subfolder e não for uma denyFolder ler nsubfolder rekursivamente
						if($check_folder == false){
						
							$this->root = $wert;
							$this->files['dir'][] = $wert.'/';
							$this->doNavigate();
						}
					}
					
					if($isdir == false && isset($this->file_type[0]) && $this->file_type[0] == '*'){

						$size = filesize($wert);
						$time = filemtime($wert);					
						$this->files[] = ['file' => $wert, 'size' => $size, 'filetime' => $time];
					}else{
					
						foreach($this->file_type as $value){
						
							$count = strlen($value);
						
							$result_type = substr($wert, -$count);
							
							if($result_type == $value){
							
								$size = filesize($wert);
								$time = filemtime($wert);
			
								$this->files[] = ['file' => $wert, 'size' => $size, 'filetime' => $time];
							}
						}
					}
				}
			}
		}
	}