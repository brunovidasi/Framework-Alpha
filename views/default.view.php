<?php
	namespace base;
	class view{
	
		private $html;
		
		public function __construct(){
		
			ob_start();
			include(DIR.'templates/default/header.tpl.php');
			include(DIR.'templates/default/default.tpl.php');
			include(DIR.'templates/default/footer.tpl.php');
			$this->html = ob_get_contents();
			ob_end_clean();
		}

		public function getHtml(){
			
			return $this->html;
		}
	}