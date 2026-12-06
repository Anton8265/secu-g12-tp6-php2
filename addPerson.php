<?php

    session_start();      // ouvrir session, slide 125
    
    $persons = $_SESSION['persons'];   //recuperer une variable de session, slide 126
    $nom = $_POST["nom"];      //recuperer parametres de requette http POST, slide 92
    $prenom = $_POST["prenom"];
    $points = $_POST["points"];

    $persons[] = ["nom" => $nom, "prenom" => $prenom, "points" => $points];
    $_SESSION['persons'] = $persons;      // sauvegarder en session, slide 125

    header("Location: index.php");  // methode de redirection vue en fiche tp
    exit;

?>