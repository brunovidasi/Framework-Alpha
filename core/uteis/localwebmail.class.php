<?php
	namespace uteis;
	
	# BETA !!!!!!!!!!!!!!!!!!!!!!!!!
	# http://wiki.locaweb.com/pt-br/Como_enviar_e-mails_com_a_fun%C3%A7%C3%A3o_mail()_do_PHP
	# http://wiki.locaweb.com.br/pt-br/Formul%C3%A1rio_n%C3%A3o_envia_e-mails._Como_resolver%3F
	# http://wiki.locaweb.com.br/pt-br/PHP_Mail_-_Como_enviar_e-mails_utilizando_a_fun%C3%A7%C3%A3o_Mail_nativa_do_PHP
	# http://felipeelia.com.br/funcao-mail-php-retorna-true-mas-o-email-nao-chega-ao-destino/

/*
// $email_remetente = 'contato@mopartners.com.br';
// $headers = "MIME-Version: 1.1\n"; // Certifique-se de utilizar o MIME 1.1, pois é o mais atual. A versão 1.0 não é recomendado.
// $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\n";
// $headers .= 'From: Contato <contato@mopartners.com.br>' . "\n"; // Remetente precisa ser uma caixa postal do mesmo dominio da hospedagem
// $headers .= "Return-Path: Teste Suporte <contato@mopartners.com.br>\n"; // return-path. Precisa ser uma caixa postal do mesmo dominio da hospedagem
// $headers .= 'Cc: Contato <contato@mopartners.com.br>' . "\n"; // Com cópia para
// $headers .= 'Bcc: Teste Suporte <mauruco@gmail.com>' . "\n"; // Cópia oculta para
// $subject = "Testando o PHP Mail Cc e Bcc"; //subject
// $to = "Mauro <mauruco@gmail.com>"; // destinatário. Você pode configurar uma variável para coletar o endereço preenchido no formulário
// $message = "Mensagem do Mail() do PHP";
// var_dump(mail($to,$subject, $message, $headers, "-f$email_remetente"));

*/

	class localwebmail{
	
		private $headers;
		private $HtmlText;
		private $localwebemail;
		public $CharSet = 'ISO-8859-1';
		public $Subject = 'Subject não adicionado';
	
		public function SetFrom($email, $name){
		
			$this->headers = 'MIME-Version: 1.1'."\n";
			$this->headers .= 'Content-type: text/html; charset=iso-8859-1' . "\n";
		
			$this->headers .= 'From: '.$name.' <'.$email.'>' . "\n";
			$this->headers .= 'Return-Path: '.$name.' <'.$email.'>' . "\n";
			$this->localwebemail = $email;
		}
		
		public function AddAddress($email, $name){
		
			$this->to = $name.' <'.$email.'>';
		}
		
		public function MsgHTML($text){
		
			$this->HtmlText = $text;
		}
	
		public function Send(){
		
			return mail($this->to, $this->Subject, $this->HtmlText, $this->headers, '-f'.$this->localwebemail);
		}
	}