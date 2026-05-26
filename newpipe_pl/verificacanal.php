<?php 
    include('banco.php');

echo	'<a href="../index.php"class="home">Home</a>';
   $urls = $_GET['verificacanal'];
	
	
	
	
	$linka = explode(",",$urls);
	$tamanho = count($linka);
	   //echo  $tamanho;
	    
 	for( $c=0;$c<$tamanho;$c++){
 	
 	
 	 $sql = "SELECT count(*) as conta  from subscriptions where  url=$linka[$c];  " ;
 	
			$consulta = $conexao->query($sql);
			
			//echo $consulta;
		

				
					
					
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					//echo $linha['conta'];
					
						$total_linha = $linha['conta'];
					} 
					
				if($total_linha == 0){
				echo $linka[$c].',<br>';
				}
				//}

			

 	
       
      //echo $pedaco.'<br>' ;

        }
	
	
	
	
	
	//$sql = "INSERT INTO playlists VALUES (null, '$nome', '$linkthumb'); ";

 
      //  $sql = "INSERT INTO playlists VALUES (null, '$nome', '$linkthumb'); ";

	//echo $sql;

      //  $consulta = $conexao->query($sql);
    
 


   // if ($consulta) {
       // header('Location:index.php?mens=ok'); 
     //   } else {
      // header('Location:index.php?mens=erro');
      //  }
    
?>
