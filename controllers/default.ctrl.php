<?php
	namespace base;

	class controller{
	
		private $view;
		private $model;
	
		public function __construct(){
		
			include(DIR.'views/default.view.php');
			$this->view = new view;
		
		}
		
		public function display(){

			echo $this->view->getHtml();
		}
	
	}
	