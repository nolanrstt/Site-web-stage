<?php
// On vérifie que le formulaire a bien été soumis via la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ⚠️ À MODIFIER : Mets ici ton adresse email pro où tu veux recevoir les demandes
    $email_reception = "nolomax21@gmail.com"; 
    
    // Récupération et nettoyage des données envoyées par le client
    $nom = htmlspecialchars(trim($_POST['nom']));
    $tel = htmlspecialchars(trim($_POST['tel']));
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $nuisible = htmlspecialchars(trim($_POST['nuisible'] ?? 'Non précisé'));
    $hauteur = htmlspecialchars(trim($_POST['hauteur'] ?? 'Non précisée'));
    $description = htmlspecialchars(trim($_POST['description']));

    // Sujet de l'email que tu vas recevoir
    $subject = "NOUVEAU DEVIS : $nom - $nuisible";

    // Corps du message (en format HTML pour que ce soit propre et lisible)
    $message = "
    <html>
    <head>
      <title>Nouvelle demande d'intervention</title>
      <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { border: 1px solid #eab308; padding: 20px; border-radius: 10px; }
        h2 { color: #eab308; }
        strong { color: #000; }
      </style>
    </head>
    <body>
      <div class='container'>
          <h2>Nouvelle demande d'intervention (FG Destruction)</h2>
          <p><strong>👤 Nom / Prénom :</strong> $nom</p>
          <p><strong>📞 Téléphone :</strong> <a href='tel:$tel'>$tel</a></p>
          <p><strong>📍 Adresse :</strong> $adresse</p>
          <hr>
          <p><strong>🐛 Type d'insecte :</strong> $nuisible</p>
          <p><strong>📏 Hauteur estimée :</strong> $hauteur</p>
          <p><strong>📝 Description :</strong><br> " . nl2br($description) . "</p>
      </div>
    </body>
    </html>
    ";

    // En-têtes obligatoires pour envoyer un email au format HTML
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    
    // ⚠️ À MODIFIER (Optionnel) : L'adresse d'expédition apparente (ex: noreply@fg-destruction.fr)
    $headers .= "From: FG Destruction Site Web <noreply@ton-domaine.com>" . "\r\n"; 

    // Tentative d'envoi de l'email
    if (mail($email_reception, $subject, $message, $headers)) {
        // Si ça marche : pop-up de succès et retour à l'accueil
        echo "<script>
                alert('Super ! Votre demande a bien été envoyée. Nous vous rappelons sous peu.'); 
                window.location.href='index.php';
              </script>";
    } else {
        // Si ça échoue (problème serveur) : message d'erreur et retour en arrière
        echo "<script>
                alert('Oups... Une erreur est survenue lors de l\'envoi. Merci de nous appeler directement au 06 86 93 14.'); 
                window.history.back();
              </script>";
    }
} else {
    // Si quelqu'un essaie d'accéder à traitement.php directement dans l'URL sans utiliser le formulaire
    header("Location: index.php");
    exit;
}
?>