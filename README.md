# dcoding

Extrait e la chaine Youtube dconding Darija specialite  PHP  Laravel 

nhtaccess :    sert à 
 est un fichier de configuration pour le serveur web Apache (pas un fichier PHP).

Il permet de définir des règles pour un répertoire spécifique, notamment pour :

        Réécrire les URL (essentiel pour les frameworks PHP et les "belles URL").

        Contrôler l'accès (mots de passe, blocage d'IP).

        Gérer les redirections et les pages d'erreur.

# ************************

Le fichier `autoload.php` (généralement `vendor/autoload.php`) est un fichier **essentiel** généré par **Composer**, le gestionnaire de dépendances de PHP.

        Son rôle est de **charger automatiquement les classes PHP** au moment où vous en avez besoin.
        Au lieu de faire manuellement `require 'MaClasse.php';` pour chaque classe, il vous suffit d'inclure ce seul fichier :
        `require_once 'vendor/autoload.php';`
        ...et toutes les classes de vos bibliothèques (dépendances) et de votre propre projet (si configuré) sont prêtes à être utilisées (ex: `new MaClasse();`).

# *****************************************

Le fichier bootstrap.php (ou public/index.php)

Rôle : C'est un fichier de configuration Backend (côté serveur).

Objectif : C'est le "point d'entrée" ou le fichier d'amorçage de l'application PHP. C'est souvent l'un des tout premiers fichiers à être exécuté.
    Tâches typiques :
        Charger le fichier vendor/autoload.php (dont nous venons de parler).
        Charger les variables d'environnement (identifiants de base de données, clés API...).
        Démarrer les sessions (session_start()).
        Initialiser le conteneur de services ou l'application (ex: dans Laravel ou Symfony).
        Définir des constantes globales.
        En résumé :
        bootstrap.php démarre le moteur de l'application PHP sur le serveur.
