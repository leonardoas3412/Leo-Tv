<?php
    include('banco.php');

    $pag = $_GET['pag'];
    $video = $_GET['video'];
    $play_destino = $_GET['play'];

    // if ($video == '') {
    //     header('Location:video.php?del=selecionavideo&cod='.$pag); 
    //     }
    // if ($play_destino == '') {
    //     header('Location:video.php?del=selecionaplay&cod='.$pag); 
    //     }
 

		$qtd_video_pl = "SELECT max(join_index)  as maior_join from playlist_stream_join where  playlist_id=$play_destino" ;


			$conta= $conexao->query($qtd_video_pl);

			if($conta == true){

				if($conta -> rowCount() >= 0){
					
					
					while($linha = $conta->fetch(PDO::FETCH_ASSOC)){
					//echo $linha['maior_join'].'<br>';
					
						$maior_join = $linha['maior_join'];
				
	
						
				}

			}
			}






   // echo $video;

    $vet_video = explode(",",$video);

    $tamanho = count($vet_video);
   
  
  
    for($c=0;$c<=$tamanho-1;$c++){

        $maior_join = $maior_join+1;

        $sql[$c] = 
        "update playlist_stream_join 
        set playlist_id =  $play_destino,join_index =  $maior_join
        where stream_id = $vet_video[$c] and playlist_id=$pag;";
	
	echo $sql[$c];
	
	
        $consulta[$c] = $conexao->query($sql[$c]);
        
    }

 

   // for($c=0;$c<=$tamanho-1;$c++){

       // if ($consulta[$c]) {
            header('Location:video.php?del=ok&cod='.$pag); 
           // } else {
          //  header('Location:video.php?del=erro&cod='.$pag);
            //}
       // }
?>
