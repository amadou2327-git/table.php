<!DOCTYPE html>
<html>
<body>

<!-- Formulaire pour demander un nombre -->
<form method="POST" action="">
    <!-- Champ pour entrer un nombre entre 1 et 50 -->
    <label>Entrez un nombre (1 à 50) : </label>
    <input type="number" name="nombre" min="1" max="50" required>
    <input type="submit" value="Afficher la table">
</form>

<?php
// Vérifie si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupère la valeur entrée par l'utilisateur
    $nombre = $_POST["nombre"];

    // Vérifie que la valeur est un entier entre 1 et 50
    if ($nombre >= 1 && $nombre <= 50) {

        // Affiche un titre avant la table
        echo "<h3>Table de multiplication de $nombre :</h3>";

        // Boucle pour afficher chaque ligne de la table
        for ($i = 1; $i <= 10; $i++) {
            $resultat = $nombre * $i; // Calcule le produit
            echo "$nombre × $i = $resultat<br>"; // Affiche le résultat
        }

    } else {
        // Message d'erreur si la valeur n'est pas valide
        echo "<p style='color:red;'>Erreur : veuillez entrer un entier entre 1 et 50.</p>";
    }
}
?>

</body>
</html>