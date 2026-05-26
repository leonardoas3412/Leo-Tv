<?php
			  $conexao = new PDO('sqlite:canal.db');
				$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				
 $tipo= $_GET['tipo'];
 
 if($tipo==1){header('Location:index.php?del=numpode');}else{
 $sqlm =  "UPDATE define_canal SET tipo =1 WHERE tipo = $tipo";
 
   $consulta = $conexao->query($sqlm);
   
   
  $sqld =  "DELETE FROM tipos WHERE id_tipo = $tipo";
  
    $consulta = $conexao->query($sqld);
    
        if ($consulta) {
        header('Location:index.php?del=deubom'); 
        } else {
       // header('Location:video.php?del=erro&cod='.$pag);
        }
     }
 echo  $tipo;
?>