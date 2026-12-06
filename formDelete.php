<?php
    // envoie de requette http avec post, slide 91
   echo '<form action="deletePerson.php" method="POST">
        <label>ID</label>
        <input type="text" name="id"/><br>
        <input type="submit" value="Supprimer"/>
        <form action="index.php" method="GET">
            <input type="submit" value="Retour">
        </form>
    </form>'

?>