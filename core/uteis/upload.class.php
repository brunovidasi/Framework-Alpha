<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
					
	******************************************************************************************/

	/*
	*
	* @expl: (* = must have)

		$upload_conf['file'] = 'arquivo';							str* nome do file input
		$upload_conf['mimes'] = ['image/gif', 'image/png'];			str  'image/gif', 'image/png', 'image/jpg', 'image/jpeg', 'image/pjpeg', 'wbm', 'vnd.wap.wbmp' padrão
		$upload_conf['max_size'] = 5242880;							int (BYTES) 0.5mb padrão
		$upload_conf['save_path'] = '../';							str
		$upload_conf['new_name'] = 'blablu';						str
		
		#INCIANDO
		$upload = new upload($upload_conf);
		
		#FUNCTION
		$up = $upload->upload();					//Retorna um array com path e name em caso de sucesso, FALSE em caso de erro
		
		$up = ['path' => '../', 'name' => 'blablu.png'];
		

		#MIMES MOST WANTED
		gif = 'image/gif', 
		png = 'image/png', 
		jpg = 'image/jpg', 'image/jpeg', 'image/pjpeg', 
		wbm = 'wbm', 'vnd.wap.wbmp'
	*
	*/

	class upload{
	
		private $save_path;
		private $mimes;
		private $new_name;
		private $file;
		private $max_size;
		private $check = TRUE;
		
		public function __construct(array $var){
		
			if(isset($var['save_path']) && $var['save_path'] != '' && !is_dir($var['save_path'])){

				$text = 'UPLOAD CLASS - Save Path não existe!';
				\core\exception::exception($errorcode, $text, __FILE__);
				
				$this->check = FALSE;
			}else{
			
				if(!isset($var['save_path']) || $var['save_path'] == ''){
				
					$this->save_path = './';
				}else{
			
					$this->save_path = $var['save_path'];
				}
			}
			
			if(!isset($var['file'])){

				$text = 'UPLOAD CLASS - Nome do arquivo não foi adicionado!';
				\core\exception::exception($errorcode, $text, __FILE__);
				
				$this->check = FALSE;
			}else{
			
				$this->file = $var['file'];
			}
			
			if(!isset($var['mimes']) || !is_array($var['mimes'])){
			
				$this->mimes = ['image/gif', 'image/png', 'image/jpg', 'image/jpeg', 'image/pjpeg', 'wbm', 'vnd.wap.wbmp'];
			}else{
			
				$this->mimes = $var['mimes'];
			}
			
			if(!isset($var['max_size']) || !is_int($var['max_size'])){
			
				$this->max_size = 5242880;
			}else{
			
				$this->max_size = $var['max_size'];
			}
			
			if(!isset($var['new_name'])){
			
				$this->new_name = FALSE;
			}else{
			
				$this->new_name = $var['new_name'];		
			}
		}
							
		private function checkFile(){

			if(isset($_FILES[$this->file]) && $_FILES[$this->file]['error'] == 0){

				return TRUE;
			}else{
			
				return FALSE;
			}
		}
		
		private function checkSize(){

			if(filesize($_FILES[$this->file]['tmp_name']) <= $this->max_size){

				return TRUE;
			}else{
			
				return FALSE;
			}
		}
		
		private function checkMime(){
		
			$check = FALSE;
		
			for($i = 0; $i < count($this->mimes); $i++){
			
				if($_FILES[$this->file]['type'] == $this->mimes[$i]){
				
					$check = TRUE;
				}
			}
			
			return $check;
		}

		
		private function checkName(){
		
			$pos = strrpos($_FILES[$this->file]['name'], '.');
			
			if($pos == FALSE) return FALSE;
			
			$mime = strtolower(substr($_FILES[$this->file]['name'], $pos + 1));
			
			//Corrigndo a extenção
			switch($mime){

				case 'jpg':
					$mime = 'jpg';
				break;
				case 'jpeg':
					$mime = 'jpg';
				break;
				case 'pjpeg':
					$mime = 'jpg';
				break;
				case 'vnd.wap.wbmp':
					$mime = 'wbm';
				break;
				case 'wbm':
					$mime = 'wbm';
				break;
			}

			if($this->new_name === FALSE){

				$name = substr($_FILES[$this->file]['name'], 0, $pos);
				
				$search = '/[^a-zA-Z0-9_]/';
					
				$ad = '';
				
				$name = preg_replace($search, $ad, $name);
				
				$name = ($name == '')? time() : $name;

				$this->new_name = $name. '.'. $mime;
				return TRUE;
			}else{
				
				$search = '/[^a-zA-Z0-9_]/';
					
				$ad = '';
				
				$name = preg_replace($search, $ad, $this->new_name);
				
				$name = ($name == '')? time() : $name;

				$this->new_name = $name. '.'. $mime;
				return TRUE;
			}
			
			return FALSE;
		}
	
		public function upload(){
		
			if($this->check === FALSE){
			
				@unlink($_FILES[$this->file]['tmp_name']);
				return FALSE;
			}

			if($this->checkFile() === FALSE){

				return FALSE;
			}

			if($this->checkSize() === FALSE){
			
				@unlink($_FILES[$this->file]['tmp_name']);
				return FALSE;
			}
			
			if($this->checkMime() === FALSE){
			
				@unlink($_FILES[$this->file]['tmp_name']);
				return FALSE;
			}
			
			if($this->checkName() === FALSE){
			
				@unlink($_FILES[$this->file]['tmp_name']);
				return FALSE;
			}
			
			$move = move_uploaded_file($_FILES[$this->file]['tmp_name'], $this->save_path.$this->new_name);
			
			if($move === FALSE) return FALSE;
			
			$var = [];
			$var['path'] = $this->save_path;
			$var['name'] = $this->new_name;
			
			return $var;
		}
	}