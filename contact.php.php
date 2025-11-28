<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact | Assurance.ci</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'menu.php'; ?>

<h1>📞 Contact – Assurance.ci</h1>

<main>

<section>

    <p>
        Vous pouvez nous contacter pour toute question, suggestion, demande d’information ou proposition de partenariat.
        Notre équipe vous répond généralement sous 24 à 48 heures.
    </p>

    <h2>📬 Coordonnées de contact</h2>

    <p><strong>Email :</strong>
        <a href="mailto:contact@assurance.ci">contact@assurance.ci</a>
    </p>

    <p><strong>Localisation :</strong> Abidjan, Côte d’Ivoire</p>

    <h2>📩 Formulaire de contact</h2>

    <form action="#" method="post">
        <label for="nom">Votre nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="email">Votre email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Votre message</label>
        <textarea id="message" name="message" rows="5" style="
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            margin-bottom: 12px;
            font-family: inherit;
            font-size: 14px;
        " required></textarea>

        <button type="submit">Envoyer le message</button>
    </form>

    <p class="form-note">
        En utilisant ce formulaire, vous acceptez notre
        <a href="politique-confidentialite.php">politique de confidentialité</a>.
    </p>

</section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
