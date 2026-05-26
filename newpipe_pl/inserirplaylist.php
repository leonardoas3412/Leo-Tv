<?php
    include('banco.php');

  //  $video = $_GET['video'];
    $nome = $_GET['nomeplaylist'];
    $linkthumb = $_GET['thumplaylist'];

      $linkthumb = 'https://i.ytimg.com/vi_webp/'.$linkthumb.'/maxresdefault.webp';
      
      
        $sql = "INSERT INTO playlists VALUES (null, '$nome', '$linkthumb'); ";

	echo $sql;

        $consulta = $conexao->query($sql);
    
 


    if ($consulta) {
        header('Location:index.php?mens=ok'); 
        } else {
       header('Location:index.php?mens=erro');
        }
    
    
?>
