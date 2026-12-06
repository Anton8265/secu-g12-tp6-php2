<?php

    session_start();      // ouvrir session, slide 125
    
    $persons = $_SESSION['persons'];   //recuperer une variable de session, slide 126
    
    $json = json_encode(["data" => $persons] ,JSON_PRETTY_PRINT);
    //encodage json, slide 132
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
         echo "<pre>" . $json . "</pre>";//echo affichage et . concatener, slides 25 et 60
    ?>  
    <form action="index.php" method="GET">
        <input type="submit" value="Retour">
    </form> 
</body>
</html>                     
   