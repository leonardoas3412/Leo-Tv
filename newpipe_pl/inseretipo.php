<?php
		$conexao = new PDO('sqlite:canal.db');
		$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  //  $video = $_GET['video'];
    $nome = $_GET['nometipo'];


 
        $sql = "INSERT INTO tipos VALUES (null, '$nome'); ";

	echo $sql;

        $consulta = $conexao->query($sql);
    
 


    if ($consulta) {
        header('Location:index.php?ok#canaistipo'); 
        } else {
      // header('Location:index.php?mens=erro');
        }
    
    
?>
