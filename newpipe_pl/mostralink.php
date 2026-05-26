<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=firefox">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>

	<h1>Playlists</h1>

	<a href="index.php"class="home">Home</a><br>
		<?php	 
		//banco
		$conexao = new PDO('sqlite:mostralink.db');
		$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
		//code
		
			$consulta = $conexao->query("select * from pl");

					while($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
					$c=$c+1;
		
							$titulo[$c] = "https://www.youtube.com/watch?v=".$linha['id'];
							
							
							echo "'".$titulo[$c]."'".',';
							
				
				}
				
					//	$sql[$c] = "INSERT INTO video VALUES (null, '$titulo[$c]', $pl[$c] )";
						//	
						//echo $sql[$c].'<br>';
							
						// $consu[$c] = $conexao->query($sql[$c]);
							
					//	if($consu[$c]) { echo 'show';} else { echo "erro";}

	?>


</body>
</html>
