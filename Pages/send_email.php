<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenir les données POST
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';

    // Valider les champs du formulaire
    if (empty($name)) {
        $errors[] = 'Le nom est vide';
    }

    if (empty($email)) {
        $errors[] = 'L\'email est vide';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L\'email est invalide';
    }

    if (empty($message)) {
        $errors[] = 'Le message est vide';
    }

    // Si pas d'erreurs, envoyer l'email
    if (empty($errors)) {
        // Adresse email du destinataire (remplacez par la vôtre)
        $recipient = "baptiste.galeota@gmail.com";

        // En-têtes supplémentaires
        $headers = "De : $name <$email>";

        // Envoyer l'email
        if (mail($recipient, $message, $headers)) {
            echo "Email envoyé avec succès !";
        } else {
            echo "Échec de l'envoi de l'email. Veuillez réessayer plus tard.";
        }
    } else {
        // Afficher les erreurs
        echo "Le formulaire contient les erreurs suivantes :<br>";
        foreach ($errors as $error) {
            echo "- $error<br>";
        }
    }
} else {
    // Pas une requête POST, afficher une erreur 403 forbidden
    header("HTTP/1.1 403 Forbidden");
    echo "Vous n'êtes pas autorisé à accéder à cette page.";
}
?>