<?php
    include('banco.php');

  //  $video = $_GET['video'];
    $nome = $_GET['nome'];
    $linkthumb = $_GET['linkthumb'];

 
        $sql = "INSERT INTO playlists VALUES (null, '$nome', '$linkthumb'); ";

	echo $sql;

        $consulta = $conexao->query($sql);
    
 


    if ($consulta) {
        header('Location:index.php?mens=ok'); 
        } else {
       header('Location:index.php?mens=erro');
        }
    
    
?>
