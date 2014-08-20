<?php
	namespace uteis;

	
	############!! DESATUALIZADA
	
	/**
	*
	* @category										DB
	* @author											Original Author <mauruco@gmail.com>
	* @copyright										2013 Mauro Cavalcanti Brizida
	* @version											Release: 2.0
	* @last modify									22/04/2013
	* @linked classes								excep.class.php			
	*
	*
	*
	* @expl: (* = must have)
	
		#Values padrão em core.inc
		$mysqli_conf = array();
		$mysqli_conf['db_host'] = 'localhost';	str
		$mysqli_conf['db_db'] = 'database';		str
		$mysqli_conf['user'] = 'user';					str
		$mysqli_conf['pass'] = '*****';					str
		
		#INCIANDO
		$mysqli = new mysqli($mysqli_conf);
		
		#FUNCTION
		$rows = $mysqli->doSelect($query);					//Devolve um array assossiativo, em caso de erro FALSE;
		
		$result = $mysqli->doQuery($query);					//Devolve o numero de rows afetados, em caso de erro FALSE;
	*
	*/
	
	class mysqli extends \mysqli{
	
		public function __construct(array $var){
		
			if(isset($var['db_host'])) $host = $var['db_host'];
			else $host = DB_HOST;
			
			if(isset($var['db_db'])) $host = $var['db_db'];
			else $db = DB_DB;
			
			if(isset($var['db_user'])) $host = $var['db_user'];
			else $user = DB_USER;
		
			if(isset($var['db_pass'])) $host = $var['db_pass'];
			else $pass = DB_PASS;
		
			@parent::__construct($host, $user, $pass, $db);

			if ($this->connect_errno != 0){

				try{
				
					throw new \exception('MYSQLI CLASS - Não foi possivel connectar com banco de dados: ' .$this->connect_error);
				}catch(\exception $e){

					$errorcode = NULL;
					$text = $e->getMessage();
					$file = __FILE__;
					$line = NULL;
					\core\excep::exception($errorcode, $text, $file, $line);
				}
				return FALSE;
			}		
		}
	
		public function __destruct(){
		
			@parent::close();
		}
		
		public function doSelect($query){
		
			$output = array();
			
			$result = $this->query($query);
			
			
			if($result  === FALSE){

				try{
				
					throw new \exception('MYSQLI CLASS - Erro com Query: ' .$this->error);
				}catch(\exception $e){

					$errorcode = NULL;
					$text = $e->getMessage();
					$file = __FILE__;
					$line = NULL;
					\core\excep::exception($errorcode, $text, $file, $line);
				}
				return FALSE;
			}

			while($rows = @$result->fetch_assoc()){
			
				$output[] = $rows;
			}
		
			$output = count($output) > 0 ? $output : FALSE;
			
			return $output;		
		}
		
		public function doQuery($query){
		
			$result = $this->query($query);
			
			if($result === FALSE){
			
				try{
				
					throw new \exception('MYSQLI CLASS - Erro com Query: ' .$this->error);
				}catch(\exception $e){

					$errorcode = NULL;
					$text = $e->getMessage();
					$file = __FILE__;
					$line = NULL;
					\core\excep::exception($errorcode, $text, $file, $line);
				}				
			}
			
			$output = $this->affected_rows > 0 ? $this->affected_rows : FALSE;
			
			return $output;
		}
	}