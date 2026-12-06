
<?php
session_start();  // debut session , slide 125
if (!isset($_SESSION['persons'])){
    $persons = [    ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],  // tableau associatif, slide 64
                ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
                ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
            ];
    
}
$persons = $_SESSION['persons'];  // recuperer une variable de session, slide 126
$dernier_id = 1;
$total_points = 0;


?>








<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div id="table_container">
        <table border="1">
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>
<?php  
    foreach ($persons as $person){
        echo "<tr>";                        // echo, slide 58
        echo "<td>".$dernier_id."</td>";
        echo "<td>".$person["nom"]."</td>";
        echo "<td>".$person["prenom"]."</td>";
        echo "<td>".$person["points"]."</td>";
        $dernier_id += 1;                //les operateurs, slide 66
        $total_points += $person["points"];
    }
?>



        </table>
        <div id="container_summary">
            <p id="p1"><?php echo count($persons); ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $total_points; ?></p>
        </div>

        <div id="container_btn">

            <form action="dataJson.php" method="POST">
                <button class="btn-consol" type="submit">ConsoleTableau
                </button>
            </form>

            <form action="formDelete.php" method="POST">
                <button class="btn-del" type="submit">Supprimer
                </button>
            </form>

            <form action="formAdd.php" method="POST">
                <button class="btn-add" type="submit">Ajouter
                </button>
            </form>

        </div>


    </div>
</body>

</html>