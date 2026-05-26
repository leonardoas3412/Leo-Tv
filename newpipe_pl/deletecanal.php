<?php
    include('banco.php');

    $canal_selecionado = $_GET['canal_selecionado'];
 

  echo   $canal_selecionado.'<br>' ;
  
  //  if ($video == '') {
      //  header('Location:video.php?del=selecionavideo&cod='.$pag); 
       // }

    //1,2,3

   // echo $video;

    $vet_canal = explode(",",$canal_selecionado);
    $tamanho = count($vet_canal);
   echo   $tamanho ;
  
  
    for($c=0;$c<=$tamanho-1;$c++){
        $sql[$c] = "delete from subscriptions where uid=$vet_canal[$c] ";
	echo   $sql[$c];
	
        $consulta[$c] = $conexao->query($sql[$c]);
    }

 

    //for($c=0;$c<=$tamanho-1;$c++){

   // if ($consulta[$c]) {
        header('Location:index.php?del=deubom'); 
      //  } else {
       // header('Location:video.php?del=erro&cod='.$pag);
       // }
    
    //}
?>
