<?php
// Début du script PHP balise <?php ...   (slide 58)

// Tableau associatif de tableaux associatifs : clé = nom du serveur,
// valeur = tableau avec "cpu", "ram" et "status" ("1" = online, "0" = offline) (slide 64)
$serveurs = array(
    "api-01"=>array("cpu"=>45,"ram"=>60,"status"=>"1"),
    "api-02"=>array("cpu"=>92,"ram"=>78,"status"=>"1"),
    "db-prod"=>array("cpu"=>70,"ram"=>95,"status"=>"1"),
    "web-01"=>array("cpu"=>30,"ram"=>40,"status"=>"1"),
    "web-02"=>array("cpu"=>55,"ram"=>65,"status"=>"0"),
    "cache-01"=>array("cpu"=>88,"ram"=>92,"status"=>"1"),
);

// Fonction avec paramètre et return (slide 71)
// Calcul du score avec les opérateurs arithmétiques (slide 66) : 100 - (cpu+ram)/2
// $serveur["cpu"] : accès à une valeur par sa clé (slide 64)
function calculerScore($serveur){
    $score = 100-($serveur["cpu"]+$serveur["ram"])/2;
    return $score;
}

// Détermine l'état du serveur (slides 66-67)
function determinerEtat($serveur){
    // Opérateur logique || (OU) dans une condition if / else if / else
    if($serveur["cpu"]>85 || $serveur["ram"]>90){
        return "Critique";
    // Appel d'une fonction dans une condition (slide 71)
    }else if(calculerScore($serveur)>=50){
        return "OK";
    }else{
        return "Attention";
    }
}

// Fonction qui calcule le résumé (nb online, score moyen, meilleur serveur)
function Resume($serveurs) {
    // Variables locales à la fonction (slide 73)
    $nbOnline = 0;
    $AvgScore = 0;
    $BestScore = 0;
    $BestServ = "";

    // Boucle foreach sur un tableau associatif (slides 64 et 69)
    foreach ($serveurs as $nom => $valeur) {

        // Si status == "1", le serveur est en ligne (slide 67)
        if ($valeur["status"] == "1") {
            $nbOnline++;
        }

        $score = calculerScore($valeur);

        // Recherche du maximum : on garde aussi le nom du meilleur serveur (slide 67)
        if ($score > $BestScore) {
            $BestScore = $score;
            $BestServ = $nom;
        }

        // Cumul des scores pour la moyenne (slide 66)
        $AvgScore += $score;
    }

    // count() : fonction native sur les tableaux (slide 65)
    $AvgScore /= count($serveurs);

    // Retourne un tableau associatif (slides 64 et 71)
    return array(
        "nbOnline" => $nbOnline,
        "avgScore" => $AvgScore,
        "bestScore" => $BestScore,
        "bestServ" => $BestServ
    );
}

// Appel de la fonction, résultat stocké dans une variable (slides 60 et 71)
$resume = Resume($serveurs);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring de serveurs</title>
</head>

<body>
<div id="table_container">

    <table id="table1" border="1">

        <tr>
            <th>Nom</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>Etat</th>
        </tr>

        <?php
        // PHP mélangé avec du HTML pour générer les lignes du tableau (slide 27)

        // Boucle foreach sur le tableau associatif (slides 64 et 69)
        foreach ($serveurs as $nom => $valeur) {

            // Choix de la couleur de fond selon le cas : if / else if / else (slide 67)
            // Offline -> gris
            if ($valeur["status"] == "0") {
                $couleur = "rgb(200,200,200)";
            }
            // Critique -> rouge
            else if (determinerEtat($valeur) == "Critique") {
                $couleur = "rgb(255,180,180)";
            }
            // Score >= 50 -> vert
            else if (determinerEtat($valeur) == "OK") {
                $couleur = "rgb(180,255,180)";
            }
            // Sinon -> orange
            else {
                $couleur = "rgb(255,220,150)";
            }

            // echo avec variable dans les guillemets doubles (slide 61)
            echo "<tr class='row' style='background-color:$couleur;'>";

            echo "<td class='serveur'>$nom</td>";
            echo "<td class='cpu'>".$valeur["cpu"]."</td>";
            echo "<td class='ram'>".$valeur["ram"]."</td>";
            // Opérateur ternaire (condition abrégée) et concaténation avec "." (slides 66-67)
            echo "<td class='status'>".($valeur["status"] == "1" ? "online" : "offline")."</td>";
            // Appel de fonctions directement dans l'echo (slide 71)
            echo "<td class='score'>".calculerScore($valeur)."</td>";
            echo "<td class='etat'>".determinerEtat($valeur)."</td>";

            echo "</tr>";
        }

        ?>

    </table>

</div>
<br><br>

<div id="resume">

    <h2>Résumé</h2>

    <!-- Affichage des valeurs du tableau associatif $resume avec echo (slides 27, 61 et 64) -->
    <p>
        Serveurs online :
        <span id="total_online_servers">
            <?php echo $resume["nbOnline"]; ?>
        </span>
    </p>

    <p>
        Score moyen :
        <span id="moy_scores">
            <?php echo $resume["avgScore"]; ?>
        </span>
    </p>

    <p>
        Meilleur serveur :
        <span id="best_serv">
            <?php echo $resume["bestServ"]; ?>
        </span>
    </p>

</div>

</body>
</html>