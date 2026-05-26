<?php 
    include('banco.php');

//	echo	'<a href="../index.php"class="home">Home</a>';

   $urls = $_GET['verificavideo'];
	

	$linka = explode(",",$urls);
	$tamanho = count($linka);
	   //echo  $tamanho;
	    
 	for( $c=0;$c<$tamanho;$c++){
 	
 	
 	 	$sql = "SELECT count(*) as conta  from streams where  url=$linka[$c];  " ;
 	
			$consulta = $conexao->query($sql);
			
		
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					//echo $linha['conta'];
					
						$total_linha = $linha['conta'];
					} 
					
				if($total_linha == 0){
				
				echo $linka[$c].',<br>';
				
				}
	

        }
	
	

    
?>
