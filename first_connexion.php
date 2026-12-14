<?php
require "config.php";

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: connexion.php");
    die();
}

$id_utilisateur = $_SESSION["id_utilisateur"];

// Liste des centres d'intérêt disponibles
$liste_interets = [
    "sport" => "Sport et bien-être",
    "culture" => "Culture et arts",
    "technologie" => "Technologie et numérique",
    "environnement" => "Environnement et écologie",
    "cuisine" => "Cuisine et gastronomie",
    "voyage" => "Voyages et découvertes",
    "musique" => "Musique et spectacles",
    "solidarite" => "Bénévolat et solidarité"
];

ecrire_entete("Vos centres d'intérêt");

// Traitement du formulaire lors de la validation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["interets"]) && is_array($_POST["interets"]) && count($_POST["interets"]) > 0) {
        
        // On filtre pour ne garder que les valeurs autorisées
        $interets_valides = [];
        foreach ($_POST["interets"] as $choix) {
            if (array_key_exists($choix, $liste_interets)) {
                $interets_valides[] = $choix;
            }
        }

        if (count($interets_valides) > 0) {
            // Transformation du tableau en chaîne séparée par des virgules (ex: "sport,cuisine")
            $chaine_interets = implode(",", $interets_valides);

            $sql = "UPDATE utilisateur SET centres_interet = ?, premiere_connexion = 0 WHERE id = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("si", $chaine_interets, $id_utilisateur);
                if ($stmt->execute()) {
                    ecrire_message("ok", "Vos centres d'intérêt ont bien été enregistrés.", "accueil.php", "Accéder à mon espace");
                    $stmt->close();
                    $conn->close();
                    ecrire_pied();
                    die();
                } else {
                    ecrire_message("erreur", "Erreur lors de l'enregistrement.", "centres_interet.php", "Réessayer");
                }
                $stmt->close();
            }
        } else {
            echo "<p>Sélection invalide. Veuillez cocher au moins un centre d'intérêt.</p>";
        }
    } else {
        echo "<p>Merci de sélectionner au moins un centre d'intérêt.</p>";
    }
}
?>

<h1>Bienvenue ! Choisissez vos centres d'intérêt</h1>
<p>Sélectionnez les thèmes qui vous intéressent pour personnaliser votre expérience :</p>

<form action="centres_interet.php" method="post">
    <fieldset>
        <legend>Thèmes disponibles</legend>
        <?php foreach ($liste_interets as $cle => $libelle): ?>
            <div>
                <input type="checkbox" id="interet_<?php echo htmlspecialchars($cle, ENT_QUOTES, 'UTF-8'); ?>" name="interets[]" value="<?php echo htmlspecialchars($cle, ENT_QUOTES, 'UTF-8'); ?>">
                <label for="interet_<?php echo htmlspecialchars($cle, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8'); ?>
                </label>
            </div>
        <?php endforeach; ?>
    </fieldset>
    <br>
    <button type="submit">Valider mes choix</button>
</form>

<?php
$conn->close();
ecrire_pied();
?>
