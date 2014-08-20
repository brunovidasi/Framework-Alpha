$(document).ready(function(){
	
	// Carrossel v1 13/08/2014 MCB
	// Expl:
	/*
	
			Min CSS
			#CarrID{
				position:relative;
				width:670px;				//--> A largura do elemento que será slided
				height:360px;				//--> A altura do elemento que será slided
				display:none;				//--> Importante
			}
			.carr .carrtela{
				position:absolute;
				top:0;
				left:0;
				overflow:hidden;
				width:100%;
				height:100%;
			}
			.carr .carrtela .sl{
				position:absolute;
				top:0;
				left:0;
				width:100%;
			}
			.carr .carrl,.carr .carrr{
				display:none;
				cursor:pointer;
			}
			.carr .carrr span::before{content:"\203A"}.carr .carrl span:before{content:"\2039"}.carr .carrr span:before{content:"\203A"}
			
			HTML
			<!--//carr edite pelo id //-->
			<div id="CarrID" class="carr" data-speed="500">
				<div class="carrtela">
					<!--// CONTENTE PARA SLIDE //-->
					<div class="sl">
						...
					</div>
					<!--// //-->
				</div>
				<a class="carrl"><span></span></a>
				<a class="carrr"><span></span></a>
			</div>
			<!--//  //-->
	*/

	$('.carr').each(function(index){
		// variaveis 
		this.sl = $(this).children('.carrtela').children('.sl');
		this.w = parseInt($(this).css('width'));
		this.h = parseInt($(this).css('height'));
		this.l = this.sl.length;
		this.a = 0;
		this.c = true;
		
		this.id = $(this).attr('id');

		// Dando um display block se ouver conteudo
		if(this.l > 0){
			$(this).css('display', 'block');
		}else{
			// Caso 0 finish
			return;
		}
		
		// Dando um display block se mais que um
		if(this.l > 1)			
			$(this).children('.carrl, .carrr').css('display', 'inline-block');
		
		// jogando o conteudo pra fora da tela, dechando a primeira imagem
		for(var i = 0; i < this.l; i++){
			if(i == 0)
				continue;
			$($(this.sl)[i]).css('left', '-3000px');
		}
		
		// Referencia a this;
		var thiz = this;
		
		//esquerda
		$(this).children('.carrl').on('click', function(event){
			
			event.preventDefault();
			
			// buscando variaveis
			var speed = parseInt($(thiz).attr('data-speed')) || 500;
			var n;


			// fechando para evitar multi cliks
			if(thiz.c == false)
				return;
			thiz.c =  false;

			// posionar proximo elemento
			if(thiz.a + 1 == thiz.l){
				n = 0;
			}else{
				n = thiz.a +1;
			}
			$(thiz.sl[n]).css('left', '100%');
			// animadno
			$(thiz.sl[thiz.a]).add(thiz.sl[n]).animate({'left' : '-=100%'}, speed, function(){
				// resetando
				thiz.a = n;
				thiz.c = true;
			});
		});
		
		// Direita 
		$(this).children('.carrr').on('click', function(event){
			
			event.preventDefault();

			// buscando variaveis
			var speed = parseInt($(thiz).attr('data-speed')) || 500;
			var n;
			
			// fechando para evitar multi cliks
			if(thiz.c == false)
				return;
			thiz.c =  false;
			
			// posionar proximo elemento
			if(thiz.a - 1 == -1){
				n = thiz.l - 1;
			}else{
				n = thiz.a - 1;
			}
			$(thiz.sl[n]).css('left', '-100%');
			//animando
			$(thiz.sl[thiz.a]).add(thiz.sl[n]).animate({'left' : '+=100%' }, speed, function(){
				// resetando
				thiz.a = n;
				thiz.c = true;
			});
		});
	});
});











	