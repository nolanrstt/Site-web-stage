# FG Destruction - Site Web Vitrine

Site vitrine officiel de **FG Destruction**, entreprise spécialisée dans la destruction de nids de frelons (asiatiques et européens) et de guêpes, intervenant sur Dijon et son agglomération.

## 🎯 Objectif du projet
Ce projet web a pour but de fournir une interface claire et rassurante pour les clients confrontés à des nuisibles dangereux. Il permet d'identifier l'insecte, de consulter une grille tarifaire transparente et de demander une intervention rapide via un formulaire de contact.

## 🛠️ Technologies utilisées
* **HTML5 / CSS3** : Structure de base du site.
* **Tailwind CSS** : Framework utilitaire pour un design moderne, responsive et un mode sombre (Dark Mode) sur mesure.
* **PHP** : Gestion des variables globales (téléphone, nom de l'entreprise) pour faciliter les mises à jour.
* **JavaScript** : Autocomplétion de l'adresse postale dans le formulaire via l'API Adresse du gouvernement français.
* **FormSubmit** : Gestion de l'envoi des e-mails du formulaire de contact sans nécessiter de backend complexe.

## 📂 Structure des fichiers
* `index.php` : Page d'accueil avec présentation de l'entreprise, certification et aide à l'identification des insectes.
* `tarifs.php` : Grille tarifaire détaillée selon la hauteur d'intervention et les frais de déplacement.
* `contact.php` : Formulaire de demande de devis dynamique.
* `img/` : Dossier contenant l'ensemble des ressources graphiques et photographiques du site.

## 🚀 Installation et Déploiement
1. Clonez ou téléchargez ce dépôt sur votre machine locale.
2. Placez les fichiers sur un serveur web supportant PHP (Apache, Nginx, ou en local via WAMP/XAMPP).
3. Modifiez l'adresse e-mail dans la balise d'action du formulaire dans `contact.php` pour utiliser FormSubmit.
4. Hébergez les fichiers sur votre solution d'hébergement finale pour activer pleinement les redirections de courriel.

## ⚖️ Mentions Légales
Le design et le code ont été pensés pour intégrer facilement les mentions légales obligatoires de l'entreprise avant la mise en production officielle.
