<?php
// --------------------------------------
// Configuration : change seulement l'email ci-dessous
// --------------------------------------
$destinataire = "contact@assurance.ci";  // Mets ton email ici
$message_envoye = false;
$erreur = false;

// --------------------------------------
// Traitement du formulaire
// --------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Anti-spam simple
    if (!empty($_POST["website"])) {
        exit; // bot détecté
    }

    $nom = trim($_POST["nom"] ?? "");
    $whatsapp = trim($_POST["whatsapp"] ?? "");
    $type = trim($_POST["type"] ?? "");

    if ($nom !== "" && $whatsapp !== "" && $type !== "") {

        $sujet = "Nouvelle demande via Assurance.ci";
        $contenu = "Nom : $nom\n";
        $contenu .= "WhatsApp : $whatsapp\n";
        $contenu .= "Type d'assurance : $type\n";
        $contenu .= "-----------------------\n";
        $contenu .= "Demande envoyée depuis la page : " . $_SERVER["HTTP_REFERER"] . "\n";

        $headers = "From: noreply@assurance.ci\r\n";

        mail($destinataire, $sujet, $contenu, $headers);
        $message_envoye = true;

    } else {
        $erreur = "Merci de remplir tous les champs.";
    }
}
?>

<!-- --------------------------------------
     FORMULAIRE HTML (visible sur toutes pages)
     -------------------------------------- -->

<form method="POST" class="universal-form">

    <?php if ($message_envoye): ?>
        <p style="color: green; font-weight: bold;">Votre demande a été envoyée avec succès. Nous vous répondrons sous peu !</p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p style="color: red; font-weight: bold;"><?php echo $erreur; ?></p>
    <?php endif; ?>

    <!-- Champ anti-spam (invisible pour humain) -->
    <input type="text" name="website" style="display:none">

    <label>Votre Nom</label>
    <input type="text" name="nom" placeholder="Ex : Kouamé Jean" required>

    <label>Votre Numéro WhatsApp</label>
    <input type="tel" name="whatsapp" placeholder="WhatsApp (+225…)" required>

    <label>Type d’Assurance Souhaitée</label>
    <select name="type" required>
        <option value="">Choisir une option</option>
        <option value="Auto">Assurance Auto</option>
        <option value="Moto">Assurance Moto</option>
        <option value="Habitation">Assurance Habitation</option>
        <option value="Santé">Assurance Santé</option>
        <option value="Voyage">Assurance Voyage</option>
        <option value="Autre">Autre Demande</option>
    </select>

    <button type="submit">Envoyer ma demande</button>

    <p class="form-note">
        📞 Un conseiller vous contactera par WhatsApp dans les plus brefs délais.
    </p>
</form>
