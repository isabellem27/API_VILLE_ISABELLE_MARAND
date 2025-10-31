# État du projet 
En cours

# Villes de france

# Description
Lorsque l'on clique sur le bouton "Ville" on arrive dans l'écran de recherche.
 Une liste propose de faire une recherche par ville, code poste ou departement.
 L'utilisateur choisit le type de recherche qu'il veut et saisit le texte ou numéro qu'il veut chercher.
 L'application génére la route correspondant à cette recherche et affiche la liste des villes correspondant à celle-ci.

## Technologies utilisées

- Symfony

## Structure du projet

    
Home
|
|- register
|- login
|- logout
|- recherche


# Installation
Installer Symfoni sur votre poste
Récupérer l'URL de ce projet en cliquant sur le bouton CODE et en copiant l'URL affichée.
Sur votre pc, aller dans le répertoire www de wamp64 créer un sous-répertoire pour copier le projet.
Ouvrez git bash par un click droit sur le répertoire.
Dans la fenêtre du terminal git, exécuter la commande git clone *URL (*faire click droit/paste pour copier l'URL)
Ouvrir le projet sous VSCode.
Ouvrir un terminal dans vscode avec Ctrl%, choisir l'onglet Terminal.
Exécuter la ligne de commande 
composer update 
Lancer le serveur wamp accessible depuis le menu "démarrage des applications" de windows
# Création de la base de données
Dans le terminal de vscode, tapez la commande:
php bin/console make:migration
puis
php bin/console doctrine:migrations:migrate
# chargement de la base
Dans le terminal de vscode , exécuter la ligne de commande 
symfony Server:start
ouvrir phpmyadmin :
Dans le navigateur web tapez:
localhost:8000
puis remplacez 8000 par /phpMyAdmin
base api_ville
identifiant: root pas de mot de passe.
cliquer sur importer, donner le chemin du fichier cliquer sur importer en bas de la page
Modifier le nom des colonnes aller dans structure, retirer ville_ et les _ dans les noms de champs et enregistrer la  pour chaque champs
pour modifier le nom d'une table aller dans opération et exécuter la modification

# lancer le serveur virtuel
Dans le terminal de vscode , exécuter la ligne de commande 
symfony Server:start
Enfin pour visualiser et interagir avec le projet ouvrez votre navigateur web et tapez l'url suivante:
localhost:8000

**Comment arrêter le projet:**
Arrêter le serveur virtuel: aller dans la fenêtre du terminal et tapez la ligne de commande:
symfony Server:stop

# Licence

Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International Public License.