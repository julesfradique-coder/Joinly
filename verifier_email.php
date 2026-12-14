<?php
require 'config.php';
require 'verification_email.php';

ecrire_entete('Vérifier mon adresse e-mail');
echo '<h1>Vérifier mon adresse e-mail</h1>';
$contexte = $_SESSION['verification_email'] ?? null;
if (!$contexte) {
    ecrire_message('erreur', 'Connectez-vous pour reprendre la vérification de votre adresse.', 'connexion.php', 'Se connecter');
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_email_valide()) {
            ecrire_message('erreur', 'Formulaire expiré. Réessayez depuis cette page.');
        } elseif (($_POST['action'] ?? '') === 'renvoyer') {
            proposer_envoi($conn);
        } else {
            $code = $_POST['code'] ?? '';
            try {
                if (!is_string($code) || !preg_match('/^[0-9]{6}$/D', $code)) {
                    throw new DomainException('Saisissez les six chiffres du code.');
                }
                if (!confirmer_code($conn, $contexte, $code)) {
                    throw new DomainException('Code incorrect.');
                }
                unset($_SESSION['verification_email']);
                $connecte = est_connecte();
                ecrire_message('ok', 'Votre adresse e-mail est confirmée.', $connecte ? 'compte.php' : 'connexion.php',
                    $connecte ? 'Mon compte' : 'Se connecter');
            } catch (DomainException $e) {
                ecrire_message('erreur', $e->getMessage());
            } catch (Throwable $e) {
                error_log('Joinly : vérification indisponible (' . get_class($e) . ').');
                ecrire_message('erreur', 'Vérification indisponible. Réessayez plus tard.');
            }
        }
    }
    if (isset($_SESSION['verification_email'])) {
?>
<p>Saisissez le code à six chiffres envoyé à <strong><?= echapper($contexte['email']) ?></strong>. Il est valable 15 minutes.</p>
<form class="formulaire" method="post">
    <?php champ_csrf_email(); ?>
    <label for="code">Code de vérification</label>
    <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
    <button class="bouton" type="submit">Confirmer mon adresse</button>
</form>
<form method="post">
    <?php champ_csrf_email(); ?>
    <button class="bouton bouton-secondaire" type="submit" name="action" value="renvoyer">Renvoyer le code</button>
</form>
<?php
    }
}
$conn->close();
ecrire_pied();
