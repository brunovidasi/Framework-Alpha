<?php
	namespace core;
	
	/******************************************************************************************
	
	@category									CORE
	@author										Mauro Brizida <mauruco@gmail.com>
	@copyright									2014 Mauro Brizida
	@version									Release: 3.0
					
	******************************************************************************************/
	
	class pdo extends \PDO{
	
		public function __construct(){
			
			$pdoOptions = [PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'];

			$PDO_DRIVER = DB_TYPE == 'mysql' ? 'mysql:host='.DB_HOST.';dbname='.DB_NAME : NULL;
		
			try{

				parent::__construct($PDO_DRIVER, DB_USER, DB_PASS, $pdoOptions);
			
			}catch(\PDOException $e){

				$errorcode = $e->getCode();
				$text = $e->getMessage();
				$file = $e->getFile();
				$line = $e->getLine();
				\core\exception::exception($errorcode, $text, $file, $line);
			}
			
			$this->setAttribute(PDO::ATTR_STATEMENT_CLASS, ['\core\stm', [$this]]);
		}
		
		public function exec($query){

			$affec = parent::exec($query);
			
			if($affec === FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDO CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return $affec;
			}
		}
		
		public function query($query){
		
			$stm = parent::query($query);
			
			if($stm == FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDO CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return $stm;
			}
		
		}
		
		public function prepare($query, $driver_options = []){
		
			$stm = parent::prepare($query, $driver_options);
			
			if($stm == FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDO CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return $stm;
			}
		}
	}

	class stm extends \PDOStatement{
	
		public $pdo;

		private function __construct(\core\pdo $pdo){
		
			$this->pdo = $pdo;
		}
		
		public function fetch($how = NULL, $orientation = NULL, $offset = NULL){
				
			$row = parent::fetch($how, $orientation, $offset);
		
			if($row === FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDOSTM CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return $row;
			}
		}
		
		public function fetchAll($how = NULL, $class_name = NULL, $ctor_args = NULL){
		
			if($class_name || $ctor_args) \core\exception::exception('0', 'Parametros adicionais não estão implementados fa função fatchALl '. __FILE__ .'160');
		
			$row = parent::fetchAll($how);
		
			if($row === FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDOSTM CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return $row;
			}
		}
		
		public function bindValue($paramno, $param, $type = NULL){
		
			$result = parent::bindValue($paramno, $param, $type = NULL);
	
			if($result === FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDOSTM CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return TRUE;
			}
		}
		
		public function execute($bound_input_params = NULL){

			$result = parent::execute($bound_input_params);
		
			if($result === FALSE){
			
				try{
				
					$error = $this->errorInfo();
					throw new \exception('PDOSTM CLASS -  ' .$error[2]);

				}catch(\exception $e){

					$errorcode = $e->getCode();
					$text = $e->getMessage();
					$file = __FILE__;
					$line = $e->getLine();
					\core\exception::exception($errorcode, $text, $file, $line);
				}
			}else{
			
				return TRUE;
			}
		}
	}
