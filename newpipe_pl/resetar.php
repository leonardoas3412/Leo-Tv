<?php 


	include('banco.php');
		$contador = 0;
			$consulta = $conexao->query("select * from subscriptions");

								
				
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
						
										$uid[$contador]	= $linha['uid'];
										$service_id[$contador]	= $linha['service_id'];
										$url[$contador]	= $linha['url'];
										$name[$contador]	= $linha['name'];
										$avatar_url[$contador]	= $linha['avatar_url'];
										$subscriber_count[$contador]	= $linha['subscriber_count'];
										$description[$contador]	= $linha['description'];				
							
							$contador=$contador+1;
					} 
					$qtd_canais_newpipe = $contador;
		//****************************************************Outro DB		
		$conexao = new PDO('sqlite:canal.db');
		$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
		
				$sqlr = "delete from subscriptions";
				$remove = $conexao->query($sqlr);



		for($c=0;$c<$qtd_canais_newpipe;$c++) {
			
	
			
				
			$sqli ="INSERT INTO subscriptions(uid,service_id,url,name,avatar_url) VALUES(null, $service_id[$c],'$url[$c]','$name[$c]','$avatar_url[$c]');";
	
	
			echo $sqli.'<br>';
			
				$consult = $conexao->query($sqli);		
		}
		
			$consulta = $conexao->query("select * from subscriptions");

					$c = 0;
				
					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){																	
					$sqlid ='INSERT INTO define_canal VALUES(null,'. $linha['uid'].',1);';			
					echo $sqlid.'<br>';
					
					$consultas[$c] = $conexao->query($sqlid);			
							$c++ ;	
					} 
				$tamanho=$c;
					
					
    for($c=0;$c<=$tamanho-1;$c++){

        if ($consultas[$c]) {
            header('Location:index.php?resetado#canaistipo'); 
            } else {
            //header('Location:video.php?del=erro&cod='.$pag);
            }
        }					
					
					
				
		
?>