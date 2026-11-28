<?php
// Début du script PHP : balise <?php ...  (slide 58)

 //Tableau associatif : clé = nom de l'étudiant, valeur = sa moyenne (slide 64)
$etudiantsNote= array(
    "JOHN"=>9,
    "BOB"=>15.5,
    "RAYANE"=>7,
    "ROSIE"=>13
);

// Déclaration d'une fonction avec paramètre et valeur de retour (slide 71)
function estAdmissible($note){
    // Condition if/else avec l'opérateur relationnel >= (slides 66-67)
    if($note>=10){
        return true;
    }else{
        return false;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes des étudiants</title>
</head>
<body>


 <h1>Liste des étudiants</h1>
<table id="table1" border="1">

    <tr>
        <th>Nom</th>
        <th>Note</th>
     </tr>


     <?php
      // Code PHP mélangé avec du HTML pour générer les lignes du tableau (slide 27)

      // Boucle foreach sur un tableau associatif : $nom = clé, $note = valeur (slides 64 et 69)
      foreach ($etudiantsNote as $nom => $note) {

     // echo : affiche du HTML dans la page générée (slide 61)
     echo "<tr class='row'>";

     // Les variables sont directement interprétées dans les guillemets doubles (slide 61)
     echo "<td class='etud'>$nom</td>";

     // Appel de la fonction + condition : vert si admissible, rouge sinon (slides 67 et 71)
     if (estAdmissible($note)) {
        echo "<td class='note' style='background-color: RGB(136,248,136);'>$note</td>";
     } else {
        echo "<td class='note' style='background-color: RGB(251,173,173);'>$note</td>";
        }

     echo "</tr>";
            }

            ?>


</table>


</body>
</html>