<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=firefox">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" media="screen" href="assets/css/estilo.css" /> 
    <title>Home</title>
</head>
	<script>
				var codvideo = [];
				var codplay = [];
				var codcanal = [];
				var codtipo = [];
				var codcanaltipo = [];
				var canaltipo_selecionado =[];

	</script>
<body>

<!--**********************************************************************Inicio e Botões principais***************************************-->
<h1 id="leotube">LeoTV</h1>

<div class="abas">
<a href="#playcriada"  class="aba">Playlist Criadas</a>
<a href="#playremota"  class="aba">Playlist Remotas</a> 
 <a href="#canaistipo"  class="aba">Canais Por Tipos</a>
<a href="#canais"  class="aba">Canais</a> <br> 
</div>
	
	<!--**********************************************************************Elementos***************************************-->
	<hr>


	<h2 id="playcriada">Playlists Pessoais</h2><br>
	<a href="#criarplaylist" class="botao">Criar Playlist</a>
	<a href="#inserirvideo" class="botao">Adcionar Videos</a>
	<a href="#verificavideo" class="botao">Verifica Videos</a>
	<a href="mostralink.php" class="botao">Mostra Links do CSV </a><br>
	<table border="0">
	<thead>
	    <tr>
		<td></td>	    
		<td></td>
		

	    </tr>
	</thead>
	<tbody>
		<?php	 
			include('banco.php');
		
			$consulta = $conexao->query("select * from playlists ORDER BY display_index asc");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<tr>
								<td>
								<img 	alt="sem imagem"
								src="'.$linha['thumbnail_url'].'"
								width="115"
								height="75"
								/>
								</td>  	

								<td>
									<a title='.$linha['name'].'  href="video/video.php?cod='.$linha['uid'].'">'.$linha['name'].'
									</a>
								</td>
								
							</tr>';
							
					} 
				}

			}


	?>
	</tbody>
	</table>

<hr>

<h2 id="playremota">Playlists Externas</h2>
<table border="0">
	<thead>
	    <tr>
		<td></td>	    
		<td></td>
	    </tr>
	</thead>
	<tbody>
		<?php	 
			include('banco.php');
		$contador = 0;
			$consulta = $conexao->query("select * from remote_playlists");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<tr>
								<td>
								<img 	alt="sem imagem"
								src="'.$linha['thumbnail_url'].'"
								width="115"
								height="75" />
								</td>  	

								<td>
									<a title='.$linha['name'].'  href='.$linha['url'].'>'.$linha['name'].'
									</a>
								</td>
							
								
							</tr>';
							
				//		echo '<script>codcanal.push('.$linha['uid'].'); </script>';
							$contador=$contador+1;
							
					} 
				}

			}


	?>
	</tbody>
	</table>	
<hr>

<h2 id="canaistipo">Canais por tipo</h2>

<a href="#movercanaltipo" class="botao">Mover para outro Tipo</a>
<a href="#addtipo" class="botao">Adcionar Tipo</a>
<a href="#reseta" class="botao">GREAT RESET</a>
<?php 

  $conexao = new PDO('sqlite:canal.db');
   
   
   
	$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 

   

 
			$consulta = $conexao->query("SELECT * from tipos");
			
$contador_tipo=0;
$contador_geral=0;

					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
						
 			echo'<button type="button" class="collapsible">'.$linha['nome'].'</button>';
				
				$tipo=$linha['id_tipo'];

 				$consulta2 = $conexao->query("select subscriptions.name,subscriptions.avatar_url,subscriptions.url,define_canal.id 
					from define_canal INNER JOIN subscriptions
					on(define_canal.inscricao = subscriptions.uid)
					WHERE define_canal.tipo = $tipo");
					
					

		echo '<div class="content">';
		echo '<a class="botao" href="#apagatipo" onclick="recebeidtipo('.$tipo.')">Apagar Tipo</a><br>';
		
					while($linha_canal = $consulta2->fetch(PDO::FETCH_ASSOC)){
			
  						echo 	'
  						
							<img 	alt="sem imagem"
								src="'.$linha_canal['avatar_url'].'"
								width="115"
								height="75"/>

									<a title='.$linha_canal['name'].'  href='.$linha_canal['url'].'>'.$linha_canal['name'].'  '.$contador_geral.'</a> 
									<input type="checkbox" id="idct'.$contador_geral.'" onclick="selecionact()"><br>';
									
 						//$contador_canal_tipo[$contador_tipo]=$contador_canal_tipo[$contador_tipo]+1;	
 						
							echo '<script>	
								codcanaltipo.push('.$linha_canal['id'].'); 
							</script>';
							$contador_geral=$contador_geral+1;
				}
 			echo'</div>';
 			//echo '<script> qtd_canaltipo.push('.$contador_canal_tipo[$contador_tipo].'); </script>';
 			
 					
 			
 			$contador_tipo=$contador_tipo+1;
				}
				



?>

	
<hr>

<h2 id="canais">Inscrições</h2>
<a href="#verificacanal" class="botao">Verifica Videos</a><br><br>
<a href="#desinscreve" class="botao">Desinscreve</a>
<table border="0">
	<thead>
	    <tr>
		<td>Seleciona</td>	    
		<td></td>
		<td></td>
		

	    </tr>
	</thead>
	<tbody>
		<?php	 
			include('banco.php');
		$contador = 0;
			$consulta = $conexao->query("select * from subscriptions");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<tr>
								<td>
								<input style="width: 40px;height: 40px;" type="checkbox" id="idc'.$contador.'" onclick="selecionac()">
								</td>
								<td>
								<img 	alt="sem imagem"
								src="'.$linha['avatar_url'].'"
								width="115"
								height="75"/>
								</td>  	

								<td>
									<a title='.$linha['name'].'  href='.$linha['url'].'>'.$linha['name'].'
									</a>
								</td>

								
							</tr>';
							
				echo '<script>codcanal.push('.$linha['uid'].'); </script>';
							
							
				
							
							
							$contador=$contador+1;
					} 
					$qtd_canais_newpipe = $contador;
					
				}

			}
		


	?>
	</tbody>
	</table>
	

	
<!--**********************************************************************Modais***************************************-->



		<!--Adiciona Tipo-->
	<div id="reseta" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
			<h2>CERTEZA MAH???<p>embaçado eça desizão</p></h2>
	
				<button onclick="reset()">absoluta</button>
				
	
		</div>
	</div>

		<!--Adiciona Tipo-->
	<div id="addtipo" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
			<h2>Adiciona Tipo</h2>
	
				Tipo <input type="text" id="nometipo"><br>
				<button onclick="criartipo()">Ok</button>
				
	
		</div>
	</div>
	
		<!--Criar Playlist-->
	<div id="criarplaylist" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
			<h2>Criar Playlist</h2>
				Nome da Playlist <input type="text" id="nomeplaylist"><br>
				Link Thumb		 <input type="text" id="linkthumb" > <br>
				
				<button onclick="criarplaylist()">Ok</button>
				
	
		</div>
	</div>	

		<!--desinscreve-->
		<div id="desinscreve" class="modal">
			<a href="#fechar" title="Fechar" class="fechar">x</a>
			<div id="janela">
				<h2>Tem certeza que quer apagar?</h2>
				<button onclick="DeletarCanal()">Remover</button>
			</div>
		</div>	
	

	
		<!--verificavideo-->
	<div id="verificavideo" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
		<h2>Verifica Video</h2><p>Se aparecer Urls você adiciona pela a aplicação de scrapping criada</p>
			
				Urls<textarea type="text" style="height:200px;"name="verificavideourl"id="verificavideourl"></textarea><br>
				
				<button onclick="verificavideos()">Ok</button>

		
			
			
		</div>
	</div>	
	
	
		<!-- verificacanal-->
	<div id="verificacanal" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
		<h2>Verifica Canal</h2><p>Se aparecer você sinscreve</p>
		
				Urls<textarea type="text" style="height:200px;"name="verificacanalurl"id="verificacanalurl"></textarea><br>
				
			
				<button onclick="verificacanal()">Ok</button>
		
			
			
		</div>
	</div>		
			<!--Adcionar Videos-->
	<div id="inserirvideo" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
		<h2>Adcionar Videos</h2><br>
		<p>As urls devem está entre aspas simples" ' " e as urls devem está separadas por virgulas, exemplo:</p><br>
		<p>'https://www.youtube.com/watch?v=fHI8X4OXluQ','https://www.youtube.com/watch?v=sjGl-pq4RxQ','https://</p><br>
		<p>OBS: Talvez só der certo mais de uma url</p><br>
			
				Urls<textarea type="text" style="height:200px; "id="urlvideosinserir"></textarea><br>
	
	<table border="1">
	<thead>
	    <tr>
		<td>Thumb</td>	    
		<td>Nome</td>
		<td>Seleciona</td>

	    </tr>
	</thead>
	<tbody>
		<?php	 
			include('banco.php');
			
			$contador_play=0;

			$consulta = $conexao->query("select * from playlists");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<tr>
							<td>
							<img 	alt="sem imagem"
							src="'.$linha['thumbnail_url'].'"
							width="115"
							height="75"/>
							</td>  	
								<td>'.$linha['name'].'</td>  
								<td>

								<input type="radio" name="linkthumb" id="idp'.$contador_play.'" onclick="mudaplaylist()">
								</td>
							</tr>';
							echo 
							'<script>
								
								codplay.push('.$linha['uid'].'); 
							</script>';
	

							$contador_play=$contador_play+1;
							//echo $contador_play;

							//echo $linha['codplay'];
					} 
				}

			}

		
	?>
	</tbody>
	</table>
	<button onclick="insertvideo()">Mover</button>
	
		
		</div>
	</div>	
	
	<div id="movercanaltipo" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
		<h2>Move para outrem</h2>

			
				

		<?php	 
			  $conexao = new PDO('sqlite:canal.db');
				$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
			$contador_tipo_move=0;

			$consulta = $conexao->query("SELECT * from tipos");

	

		
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<p>'.$linha['nome'].'</p>  
					<input type="radio" name="linkthumb" id="idt'.$contador_tipo_move.'" onclick="mudatipo()"><br>';
							
							echo 
							'<script>
								
								codtipo.push('.$linha['id_tipo'].'); 
							</script>';
	

							$contador_tipo_move=$contador_tipo_move+1;
							//echo $contador_play;

							//echo $linha['codplay'];
					} 
		


		
	?>

	<button onclick="MoveCanalTipo()">Mover</button>
	
		
		</div>
	</div>	

</ul>
	<!--**********************************************************************Scripts***************************************-->
	<script>
var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.display === "block") {
      content.style.display = "none";
    } else {
      content.style.display = "block";
    }
  });
}
</script>


	<script>
	
	var selecionado =[];
	
//	var play_selecionada = [];

	var play_selecionada;

		//function seleciona(){
			//selecionado =[]
			//var qtd_videos =  <?php// echo $contador-1;?>;
	

			// for(var c=0;c<=qtd_videos;c++){
			// 	 var checar = document.getElementById('id'+c);

				 
				// 	 if(checar.checked) {
				 	// 	selecionado.push(codvideo[c]);
			 //	 	} 

			 //	}
			//alert(selecionado);
			//var selecionado_levar = selecionado.join(',');
		//	}
			
	
		function mudaplaylist(){
			var qtd_pl =  <?php echo $contador_play-1;?>;

			for(var c=0;c<=qtd_pl;c++){
			 	 var checar = document.getElementById('idp'+c);

				 
				 	 if(checar.checked) {
						//play_selecionada = [];
						//play_selecionada.push(codplay[c]);
						
						 play_selecionada = codplay[c];
			 	 	} 

			 	}
			// alert(play_selecionada);
		}

	</script>
	<script>
		function insertvideo(){
		
		var urlvideosinserir = document.getElementById('urlvideosinserir').value;
			//alert(urls);
			location.href="inserirvideos.php?play="+play_selecionada+"&urlinserir="+urlvideosinserir;
		}

		function criarplaylist(){
			var linkthumb = document.getElementById('linkthumb').value;
			var nomeplaylist = document.getElementById('nomeplaylist').value;

			location.href="inserirplaylist.php?nomeplaylist="+nomeplaylist+"&thumplaylist="+linkthumb;
		}

		function verificavideos(){
			var verificavideos = document.getElementById('verificavideourl').value;
			location.href="verificavideos.php?verificavideo="+verificavideos;
		}

		function verificacanal(){
			var verificacanal = document.getElementById('verificacanalurl').value;
			location.href="verificacanal.php?verificacanal="+verificacanal;
		}
	</script>
	
	
	<script>
	var canal_selecionado= [];	

	function selecionac(){
	canal_selecionado =[];
			var qtd_canal =  <?php echo $contador;?>;
	

			 for(var c=0;c<qtd_canal;c++){
			 	 var checar = document.getElementById('idc'+c);

				 
				 	 if(checar.checked) {
				 	 	canal_selecionado.push(codcanal[c]);
			 	 	} 

			 	}
			//alert(canal_selecionado);
	} 
	function DeletarCanal(){
			//alert(selecionado);
			location.href="deletecanal.php?canal_selecionado="+canal_selecionado;
		}
	</script>
		<script>


	function selecionact(){
				canaltipo_selecionado = [];
			var qtd_canaltipo =  <?php echo $contador_geral;?>;

									
			 for(var c=0;c<qtd_canaltipo;c++){
					
		
			 	 var checar = document.getElementById('idct'+c);

				 
				 	 if(checar.checked) {
				 	 	canaltipo_selecionado.push(codcanaltipo[c]);
				 	 
							
			 	 	} 
				
			 	}

		
		//alert(canaltipo_selecionado);
			//alert(qtd_canal);
	} 
	</script>
<script>
	var tipo_selecionado = [];
		function mudatipo(){
		
			var qtd_tipo =  <?php echo $contador_tipo_move-1;?>;

			for(var c=0;c<=qtd_tipo;c++){
			 	 var checar = document.getElementById('idt'+c);

				 
				 	 if(checar.checked) {
				 	 	tipo_selecionado = [];						
						//tipo_selecionado = codtipo[c];
						
						tipo_selecionado.push(codtipo[c]);
			 	 	} 

			 	}
			 //alert(tipo_selecionado);
		}
	</script>
		<script>
	function MoveCanalTipo(){
			//alert(tipo_selecionado);
			location.href="mover_canaltipo.php?canaltipo_selecionado="+canaltipo_selecionado+"&tipo_selecionado="+tipo_selecionado;
		}
		
	</script>
	<script>
	function criartipo(){
		var nometipo = document.getElementById('nometipo').value;
		location.href="inseretipo.php?nometipo="+nometipo;
	}
	</script>
	<script>
		function reset(){
			location.href="resetar.php";
		}
	</script>
	<script>
	function recebeidtipo(tipo){
	if(confirm('deseja realmente excluir o registro?')){
      location.href="apagatipo.php?tipo="+tipo;
      }
      
		
			
	}
	</script>

</body>
</html>
