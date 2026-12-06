<?php
       // envoie de requette http avec post, slide 91
   echo '<form action="addPerson.php" method="POST">  
        <label>nom</label>
        <input type="text" name="nom"/><br>
        <label>prenom</label>
        <input type="text" name="prenom"/><br>
        <label>points</label>
        <input type="number" name="points"/><br>
        <input type="submit" value="Ajouter"/>
        <form action="index.php" method="GET">
            <input type="submit" value="Retour">
        </form>
    </form>'

?>