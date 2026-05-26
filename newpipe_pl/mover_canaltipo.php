<?php
			  $conexao = new PDO('sqlite:canal.db');
				$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $canaltipo_selecionado = $_GET['canaltipo_selecionado'];
    $tipo_selecionado = $_GET['tipo_selecionado'];


    // if ($video == '') {
    //     header('Location:video.php?del=selecionavideo&cod='.$pag); 
    //     }
    // if ($play_destino == '') {
    //     header('Location:video.php?del=selecionaplay&cod='.$pag); 
    //     }
 

		//$qtd_video_pl = "SELECT max(join_index)  as maior_join from playlist_stream_join where  playlist_id=$play_destino" ;


			//$conta= $conexao->query($qtd_video_pl);

		//	if($conta == true){

			//	if($conta -> rowCount() >= 0){
					
					
			//		while($linha = $conta->fetch(PDO::FETCH_ASSOC)){
					//echo $linha['maior_join'].'<br>';
					
			//			$maior_join = $linha['maior_join'];
				
	
						
			//	}

		//	}
		//	}


   // echo $video;

    $vet_canal = explode(",",$canaltipo_selecionado);

    $tamanho = count($vet_canal);
   
  
  
    for($c=0;$c<=$tamanho-1;$c++){

        //$maior_join = $maior_join+1;

        $sql[$c] = 
        "update define_canal 
			set tipo =  $tipo_selecionado
			where id = $vet_canal[$c];";
			
			
	
	echo $sql[$c];
	
	
        $consulta[$c] = $conexao->query($sql[$c]);
        
    }

 

    for($c=0;$c<=$tamanho-1;$c++){

        if ($consulta[$c]) {
            header('Location:index.php?tipomudado#canaistipo'); 
            } else {
           // header('Location:video.php?del=erro&cod='.$pag);
            }
        }
?>
