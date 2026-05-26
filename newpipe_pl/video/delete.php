<?php
    include('banco.php');

    $video = $_GET['video'];
    $pag = $_GET['pag'];

    if ($video == '') {
        header('Location:video.php?del=selecionavideo&cod='.$pag); 
        }

    //1,2,3

   // echo $video;

    $vet_video = explode(",",$video);
    $tamanho = count($vet_video);
   
  
  
    for($c=0;$c<=$tamanho-1;$c++){
        $sql[$c] = "delete from playlist_stream_join where stream_id=$vet_video[$c] and playlist_id=$pag;";

        $consulta[$c] = $conexao->query($sql[$c]);
    }

 

    //for($c=0;$c<=$tamanho-1;$c++){

   // if ($consulta[$c]) {
        header('Location:video.php?del=ok&cod='.$pag); 
        //} else {
      //  header('Location:video.php?del=erro&cod='.$pag);
       // }
    
    //}
?>
