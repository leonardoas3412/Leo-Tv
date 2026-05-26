<?php
    include('banco.php');

  //  $video = $_GET['video'];
    $play = $_GET['play'];
    $urls = $_GET['urlinserir'];
	

	// $cadacaracter = explode("",$urls);

	// for($c=0;c<count($cadacaracter);$c++){
	// 	if($cadacaracter==','){}else{} 
	// }

	$linka = explode(",",$urls);

	$tamanho = count($linka);
	$failed_count = 0;
	   // echo  $tamanho;
	    
 	for( $c=0;$c<$tamanho;$c++){	
 		 $sql = "SELECT count(*) as conta  from streams where  url=$linka[$c];  " ;
 	
		$consulta = $conexao->query($sql);
			
			//echo $consulta;		
		while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
			//echo $linha['conta'];
					
			$total_linha = $linha['conta'];
		} 				
			if($total_linha == 0){
				//echo $linka[$c].'<br>';
				echo 'FALTA VIDEO NO BANCO DE DADOS<BR> USE UMA FUNCIONALIDADE DE NOSSA APLICAÇÃO PARA SABER QUAIS VIDEOS FALTAM E ADICIONE AS URLS DESSES VIDEOS PELA APLICAÇÃO DO NODE JS DE INSERIR VIDEOS';
				$pedaco=0;
				break;
				
			}

			if($c==0){
				$pedaco = array("SELECT * from streams where  url=$linka[$c] or ");
				
			}
				
			if($c>0&&$c<$tamanho-1){
			//  $pedaco[$c] =  "url="$linka[$c]"  or ";
			array_push($pedaco, "url=$linka[$c]  or ");
				
			}
				
			if($c==$tamanho-1){
			//$pedaco[$c] =  "url=$linka[$c] ";
			array_push($pedaco, "url=$linka[$c];");
			}
			
			if($tamanho-1==0){
				
			$pedaco = array("SELECT * from streams where  url=$linka[$c]");
			}
        
      }
      
      


 	$sqls = implode($pedaco);
  
	echo $sqls;

		$qtd_video_pl = "SELECT max(join_index)  as maior_join from playlist_stream_join where  playlist_id=$play" ;


			$conta= $conexao->query($qtd_video_pl);

			if($conta == true){

				if($conta -> rowCount() >= 0){
					
					
					while($linha = $conta->fetch(PDO::FETCH_ASSOC)){
					//echo $linha['maior_join'].'<br>';
					
						$maior_join = $linha['maior_join'];
				
	
						
				}

			}
			}
			//Inserir
			//if (var_dump($maior_join)==NULL){
				//$maior_join = 0;
				//echo 'é zero agr';
			//};
			
			$c=0;
			
			$consulta = $conexao->query($sqls);

			if($consulta == true){

				if($consulta -> rowCount() >= 0){
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					// echo $c;
					$idt=$linha['uid'];
					
					//echo $linha['title'].'<br>';
					
					$maior_join = $maior_join+1;
					
					$sqli[$c] = "INSERT INTO playlist_stream_join VALUES ($play,$idt,$maior_join);";
					
					echo $sqli[$c];
					//join index tudo indica ser a PK de cada playlist ainda que na tabela se repita mas mas não para cada playlist
				
						 $consultas[$c] = $conexao->query($sqli[$c]);
						 if ($consultas[$c]!=true) {
							$failed_count = $failed_count+1;
							 } //else {

					 $c = $c+1;
					// echo $c;
				}
				
				$tamanho = $c;
				
			}
			}



 	
  	//  if ($failed_count==0) {
           header('Location:video/video.php?del=ok&cod='.$play); 
          //  } 
 



    
    
?>
