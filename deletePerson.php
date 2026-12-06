<?php
   session_start();// debut session, slide 125

   $persons = $_SESSION['persons'] ?? [] ; //recuperer une variable de session, slide 126
   
   $id = (int) $_POST['id'];  //recuperer parametre de requette http POST, slide 92
           // cast, slide 62
   for($i=1;$i<=count($persons);$i++){  // boucle for, slide 69
      if($id == $i){
         unset($persons[$i-1]);
         $persons = array_values($persons);
         break;
      }
   }

   $_SESSION['persons'] = $persons;  // sauvegarder en session, slide 125
       
    header('Location: index.php');  // methode de redirection vue en fiche tp
    exit; 
?>    