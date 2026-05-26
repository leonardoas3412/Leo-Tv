<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=firefox">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo;?></title>
	<link rel="stylesheet" type="text/css" media="screen" href="../assets/css/estilo.css" />
	<link href="css/styles.css" rel="stylesheet" />
	<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> 
	<script>
				var codvideo = [];
				var codplay = [];
	</script>
</head>
<body class="bg-primary">



<?php	 
			include('banco.php');
			$cod= $_GET['cod'];

			echo'
			<script>
			var pag = '.$cod.';
			</script>'; 

	

			$consulta = $conexao->query("select * from playlists");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
				
						if($cod == $linha['uid']){
							$titulo = $linha['name'];
						}
							
					} 
				}

			}
			
			

	
		
	?>

<div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">



	<h1><?php echo $titulo;?></h1>


<input type="hidden" onload="seleciona()">
<input type="hidden" onload="mudaplaylist()">

<!--**********************************************************************Conteudo Principal***************************************-->
	<div class="card-body">
	<form name="formulario">
	<a href="../index.php" class="home">Home</a>
		<a href="#detetar"class="botao">DELETAR</a>
		<a href="#mover"class="botao">MOVER</a>
		
	</div>
	<div id="qnts_selecionado"> </div>
	
	<table id="datatablesSimple" border="0">
	<thead>
	    <tr>
		<td><input type=checkbox name="selall" onClick="CheckAll()" style="width: 30px;height: 30px;"><span id="checar">Marcar todos</span><br></td>
		<td>nada</td>	    
		<td></td>
		<td></td>

	    </tr>
		
	</thead>
	<tbody>
		<?php	 


		$contador=0;
			$consulta = $conexao->query('
			select playlist_stream_join.playlist_id ,streams.title, streams.url, streams.thumbnail_url,streams.uid
         from playlist_stream_join INNER JOIN streams
			on(playlist_stream_join.stream_id = streams.uid)
			
			where playlist_stream_join.playlist_id ='.$cod.'');
			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					
					echo 	'<tr>
								<td>
								<input class="form-check-input" type="checkbox" name="selectvid" id="id'.$contador.'" onclick="seleciona()" style="width: 60px;height: 60px;" required>
								</td>
					<td></td>
							<td>
							<img
							class="img-thumbnail" 
							alt="Roubei a imagem parça"
							src="'.$linha['thumbnail_url'].'"
							width="120"
							height="75" />
							</td>  	

								<td>
									<a class="small text-white stretched-link" title='.$linha['title'].'  href="'.$linha['url'].'"> '.$linha['title'].' </a>								
								</td> 
								

								
							</tr>';

							echo 
							'<script>
								
								codvideo.push('.$linha['uid'].'); 
							</script>';

						// echo $linha['uid'];
						// echo '//////////////////////';
						// echo 'id'.$contador.'';
						// echo '//////////////////////';
						$contador=$contador+1;
							
					} 
				}

			}

		
	?>
	</tbody>

	</table>
	</form>

<!--**********************************************************************Modais***************************************-->
	<!--Remover-->
	<div id="detetar" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
			<h2>Remover</h2>
			<button onclick="Deletar()">Remover</button>
		</div>
	</div>	

<!--Mover-->
	<div id="mover" class="modal">
		<a href="#fechar" title="Fechar" class="fechar">x</a>
		<div id="janela">
			<h2>mover</h2>
	<table border="1">
	<thead>
	    <tr>
		<td>thumb</td>	    
		<td>Nome</td>
		<td>Seleciona</td>

	    </tr>
	</thead>
	<tbody>
		<?php	 
			//include('banco.php');
			
			$contador_play=0;

			$consulta = $conexao->query("select * from playlists ORDER BY display_index asc");

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					echo 	'<tr>
							<td>
							<img 	alt="alternative text for the liked image"
							src="'.$linha['thumbnail_url'].'"
							width="115"
							height="75"/>
							</td>  	
								<td>'.$linha['name'].'</td>  
								<td>

								<input type="radio" name="playlist" id="idp'.$contador_play.'"  onclick="mudaplaylist()" required>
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
	<button onclick="Mover()">Mover</button>
	</div>
	</div>	

    </div>
						</div>
					</div>
				</div>
			</main>
		</div>
</div>	
<!--**********************************************************************Script***************************************-->
	<script>
	var selecionado =[];
	var play_selecionada = [];


		function seleciona(){
			selecionado =[];




			var qtd_videos =  <?php echo $contador-1;?>;
	

			 for(var c=0;c<=qtd_videos;c++){
			 	 var checar = document.getElementById('id'+c);

				 
				 	 if(checar.checked) {
				 	 	selecionado.push(codvideo[c]);
			 	 	}

					  


			document.getElementById("qnts_selecionado").innerHTML='Tem '+selecionado.length+' video selecionados.';
			 	}
			
			//var selecionado_levar = selecionado.join(',');
			}
			
	
		function mudaplaylist(){
			var qtd_pl =  <?php echo $contador_play-1;?>;

			for(var c=0;c<=qtd_pl;c++){


			 	 var checar = document.getElementById('idp'+c);

				 
				 	 if(checar.checked) {
						play_selecionada = [];
						play_selecionada.push(codplay[c]);
			 	 	} 

			 	}
			// alert(play_selecionada);
		}

		function Deletar(){
			//alert(selecionado);
			location.href="delete.php?video="+selecionado+"&pag="+pag;
		}

		function Mover(){
			//alert('selecionado');
			location.href="mover.php?video="+selecionado+"&play="+play_selecionada+"&pag="+pag;
		}
	</script>
	<script language=javascript>

let cont = 0;
function CheckAll() { 
   for (var i=0;i<document.formulario.elements.length;i++) {
     var x = document.formulario.elements[i];
     if (x.name == 'selectvid') { 
x.checked = document.formulario.selall.checked;
} 
}
if (cont == 0){    
var elem = document.getElementById("checar");
elem.innerHTML = "Desmarcar todos";
cont = 1;
} else {
var elem = document.getElementById("checar");
elem.innerHTML = "Marcar todos";
cont = 0;
}
seleciona();
} 

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="../assets/js/scripts.js"></script>
</body>
</html>
