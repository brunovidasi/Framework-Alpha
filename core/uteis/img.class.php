<?php
	namespace uteis;
	/******************************************************************************************
	
	@category									uteis
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 2.0
	
	!! Recomendo aumentar o limit de memoria para 80MB (+/- o que um img de 4MB Precisa)   expl:	ini_set('memory_limit','80M');	
	!!Recomendo aumentar o limite de tempo para 5min expl:	set_time_limit(300);
					
	******************************************************************************************/

	/*
	* @expl: (* = must have)
	
		$img_conf = [];
		$img_conf['name'] = 'bla.gif';					str *
		$img_conf['path'] = '';							str
		$img_conf['new_path'] = '../';					str
		$img_conf['new_name'] = 'blu';					str
		$img_conf['new_width'] = 600;					int
		$img_conf['new_height'] = 600;					int
		$img_conf['quality'] = 3;						int (1 - 100) standart 100
		$img_conf['bg_color']['r'] = 90;				int (0 - 255) standart 255
		$img_conf['bg_color']['g'] = 80;				int (0 - 255) standart 255
		$img_conf['bg_color']['b'] = 70;				int (0 - 255) standart 255
		
		#INCIANDO
		$img = new img($img_conf);
		
		#FUNCTION
		$img->resize();						//Apenas diminui a imagem, mantendo as dimensões	 //devolve TRUE com successo e FALSE se ocorre um erro
		
		$img->crop();						//Corta a imagen tambem		//devolve TRUE com successo e FALSE se ocorre um erro

		$name = $img->getFinalName();		//Se successo o nome da img com mime expl: "seunome.jpg"
	*
	*/
	
	class img{
	
		private $path;
		private $name;
		private $width;
		private $height;
		private $new_path;
		private $new_name;
		private $new_width;
		private $new_height;
		private $quality;
		private $mime;
		private $bg_color;
		
		private $final_name = FALSE;
		private $check = TRUE;
		
	
		public function __construct(array $var){
		
			//checando a original
			if(!isset($var['path']) || $var['path'] == ''){
			
				$this->path = './';
			}else{
			
				$this->path = $var['path'];
			}
			
			if(!isset($var['name'])){

				$text = 'IMG CLASS - Falta nome da imagem';
				\core\exception::exception($errorcode, $text, __FILE__);
				
				$this->check = FALSE;
			}else{
			
				if(!file_exists($this->path. $var['name'])){

					$text = 'IMG CLASS - Imagem não foi encontrada em '. $this->path. $var['name'];
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{
					
					$this->name = $var['name'];
					$imgsize = getimagesize($this->path. $this->name);
			
					//descobir o tipo de imagem
					$type = explode('/', $imgsize['mime']);
					$mime = strtolower($type[1]);

					//se o typo não for suportado;
					switch($mime){
					
						case 'jpg':		$mime = 'jpg';
						break;
						case 'jpeg':		$mime = 'jpg';
						break;
						case 'pjpeg':	$mime = 'jpg';
						break;
						case 'pjpg':		$mime = 'jpg';
						break;
						case 'gif':		$mime = 'gif';
						break;
						case 'png':		$mime = 'png';
						break;
						case 'wbm':	$mime = 'wbm';
						break;
						case 'vnd.wap.wbmp':	$mime = 'wbm';
						break;
						default:
						die(print('Mime não surportado'));
					}
					
					$this->mime = $mime;
					$this->width = $imgsize[0];
					$this->height = $imgsize[1];
				}
			}
			
			//checando novos dados
			if(!isset($var['new_name'])){
		
				$this->new_name = $this->name;
			}else{
			
				$this->new_name = $var['new_name']. '.'. $this->mime;
			}
			
			if(!isset($var['new_path'])){
			
				$this->new_path = $this->path;
			}else{
			
				if(!is_dir($var['new_path'])){

					$text = 'IMG CLASS - Pasta final não existe!';
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{
			
					$this->new_path = $var['new_path'];
				}
			}
			
			if(!isset($var['new_width'])){
			
				$this->new_width = $this->width;
			}else{
			
				if(!is_numeric($var['new_width'])){

					$text = 'IMG CLASS - Width não e do tipo INTEGER!';
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{
				
					$this->new_width = $var['new_width'];
				}
			}
			
			if(!isset($var['new_height'])){
			
				$this->new_height = $this->height;
			}else{
			
				if(!is_numeric($var['new_height'])){

					$text = 'IMG CLASS - Height não e do tipo INTEGER!';
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{
			
					$this->new_height = $var['new_height'];
				}
			}
			
			if(!isset($var['quality'])){
			
				if($mime == 'png') $this->quality = 9;
				else $this->quality = 100;
			}else{
			
				if(!is_int($var['quality'])){

					$text = 'IMG CLASS - Quality não e do tipo INTEGER!';
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{
			
					if($mime == 'jpg'){
					
						$this->quality = $var['quality'];
					}else{
					
						$this->quality = ceil($var['quality'] / 10 - 1);
					}
				}
			}
			
			if(!isset($var['bg_color'])){
			
				$this->bg_color = [];
				$this->bg_color['r'] = 255;
				$this->bg_color['g'] = 255;
				$this->bg_color['b'] = 255;
			}else{
			
			
				if(!isset($var['bg_color']['r']) || !isset($var['bg_color']['g']) || !isset($var['bg_color']['b'])){

					$text = 'IMG CLASS - BG Color não foi adicionada corretamente ([\'bg_color\'][\'r\'], [\'bg_color\'][\'g\'], [\'bg_color\'][\'b\'])';
					\core\exception::exception($errorcode, $text, __FILE__);
					
					$this->check = FALSE;
				}else{		
			
					if(!is_int($var['bg_color']['r']) || !is_int($var['bg_color']['g']) || !is_int($var['bg_color']['b'])){

						$text = 'IMG CLASS - BG Color [R,G,B] não e do tipo INTEGER!';
						\core\exception::exception($errorcode, $text, __FILE__);
						
						$this->check = FALSE;
					}else{
				
						$this->bg_color = $var['bg_color'];
					}
				}			
			}
		}
		
		public function resize(){
		
			if($this->check == FALSE) return FALSE;
		
			$height = $this->height;
			$width = $this->width;
			
			//se largura for maoior que altura
			if($this->width > $this->new_width || $this->height > $this->new_height){


				$width = $this->new_width;
				$percents = 100 / $this->width * $this->new_width;				
				$height = $this->height / 100 * $percents;			
			}
			
			//se altura for maoior que largura
			if($this->new_height < $height){

				$height = $this->new_height;
				$percents = 100 / $this->height * $this->new_height;
				$width = $this->width / 100 * $percents;
			}
			
			//criar imagem original
			switch($this->mime){
			
				case 'jpg': $img = imagecreatefromjpeg($this->path.$this->name);
				break;
			
				case 'png': $img = imagecreatefrompng($this->path.$this->name);
				break;
			
				case 'gif': $img = imagecreatefromgif($this->path.$this->name);
				break;
			
				case 'wbm': $img = imagecreatefromwbmp($this->path.$this->name);
				break;
			}	
			
			// Resample
			$img_p = imagecreatetruecolor($width, $height);
			
			//preservando transparancia
			if($this->mime == 'gif' or $this->mime == 'png'){
			
				imagecolortransparent($img_p, imagecolorallocatealpha($img_p, 0, 0, 0, 127));
				imagealphablending($img_p, FALSE);
				imagesavealpha($img_p, TRUE);
			}
			
			//criando e recortando
			imagecopyresampled($img_p, $img, 0, 0, 0, 0, $width, $height, $this->width, $this->height); 

			//salvar
			switch($this->mime){
			
				case 'jpg': $img = imagejpeg($img_p, $this->new_path. $this->new_name, $this->quality);
				break;
			
				case 'png': $img = imagepng($img_p, $this->new_path. $this->new_name, $this->quality);
				break;
			
				case 'gif': $img = imagegif($img_p, $this->new_path. $this->new_name);
				break;
			
				case 'wbm': $img = imagewbmp($img_p, $this->new_path. $this->new_name);
				break;
			}
			
			$this->final_name = $this->new_name;
			
			imagedestroy($img_p);
			return TRUE;
		}
		
		public function crop(){
		
			if($this->check == FALSE) return FALSE;
		
			//se a menor em todas dimenções
			$height = $this->height;
			$width = $this->width;
		
			//se largura for maoior que altura
			if($this->width > $this->new_width && $this->height > $this->new_height && $this->width > $this->height){
			
				$height = $this->new_height;
				$percents = 100 / $this->height * $this->new_height;
				$width = $this->width / 100 * $percents;
			}
			
			//se altura for maoior que largura
			if($this->width > $this->new_width && $this->height > $this->new_height && $this->width < $this->height){
			
				$width = $this->new_width;
				$percents = 100 / $this->width * $this->new_width;				
				$height = $this->height / 100 * $percents;
			}
			
			//fator de distancia para centralizar e recortar
			$x_faktor = ($width - $this->new_width) / 2;
			$y_faktor = ($height - $this->new_height) / 2;

			
			//criar imagem original
			switch($this->mime){
			
				case 'jpg': $img = imagecreatefromjpeg($this->path.$this->name);
				break;
			
				case 'png': $img = imagecreatefrompng($this->path.$this->name);
				break;
			
				case 'gif': $img = imagecreatefromgif($this->path.$this->name);
				break;
			
				case 'wbm': $img = imagecreatefromwbmp($this->path.$this->name);
				break;
			}	
			
			// Resample
			$img_p = imagecreatetruecolor($this->new_width, $this->new_height);
			
			//preservando transparancia
			if($this->mime == 'gif' or $this->mime == 'png'){
			
				imagecolortransparent($img_p, imagecolorallocatealpha($img_p, 0, 0, 0, 127));
				imagealphablending($img_p, FALSE);
				imagesavealpha($img_p, TRUE);
			}else{
			
				//cor de fundo caso imagem seja menor e não seja transparente
				$color = imagecolorallocate($img_p, $this->bg_color['r'], $this->bg_color['g'], $this->bg_color['b']);
				imagefill($img_p, 0, 0, $color);
			}
			
			//criando e recortando
			imagecopyresampled($img_p, $img, -$x_faktor, -$y_faktor, 0, 0, $width, $height, $this->width, $this->height); 

			//salvar
			switch($this->mime){
			
				case 'jpg': $img = imagejpeg($img_p, $this->new_path.$this->new_name, $this->quality);
				break;
			
				case 'png': $img = imagepng($img_p, $this->new_path.$this->new_name, $this->quality);
				break;
			
				case 'gif': $img = imagegif($img_p, $this->new_path.$this->new_name);
				break;
			
				case 'wbm': $img = imagewbmp($img_p, $this->new_path.$this->new_name);
				break;
			}
			
			$this->final_name = $this->new_name;
			
			imagedestroy($img_p);
			return TRUE;
		}
		
		public function getFinalName(){
		
			return $this->final_name;
		}
	}
