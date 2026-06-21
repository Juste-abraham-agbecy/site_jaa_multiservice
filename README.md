# Documentation - Site E-Commerce JAA Multiservice

Bienvenue dans le guide complet de votre site e-commerce **JAA Multiservice**. 

Ce site a été conçu pour être moderne, dynamique, entièrement responsive, et prêt à l'emploi. Ce document explique la structure du projet, les technologies utilisées, le fonctionnement de la base de données, et comment gérer vos articles.

---

## 🛠️ Stack Technique

* **Front-end :** HTML5, CSS3 (variables CSS, Flexbox, Grid), JavaScript (ES6, animations dynamiques, AJAX).
* **Back-end :** PHP 8 (approche modulaire, sécurité CSRF et XSS).
* **Base de données :** MySQL (PDO sécurisé).

---

## 📁 Structure des Fichiers

Les fichiers sont organisés comme suit dans le dossier `jaa-multiservice/` :

```text
jaa-multiservice/
├── index.php                 # Page d'accueil (Hero Slider, Catégories, Tendances)
├── category.php              # Page de catégorie dynamique (avec tri et recherche)
├── product.php               # Fiche détaillée d'un article (choix des quantités, articles similaires)
├── cart.php                  # Panier d'achat (mise à jour des quantités et simulation de commande)
├── config.php                # Connexion à la base de données (PDO) et utilitaires de sécurité
├── database.sql              # Script SQL d'initialisation (tables et données de démonstration)
├── test_db.php               # Script de diagnostic et d'auto-correction pour la base de données
├── README.md                 # Ce fichier de documentation
├── includes/
│   ├── header.php            # En-tête responsive avec menu de navigation et compteur de panier
│   └── footer.php            # Pied de page avec réassurance et coordonnées de contact
├── assets/
│   ├── css/
│   │   └── style.css         # Styles généraux du site (système de design, animations, adaptabilité)
│   └── js/
│       └── script.js         # Scripts d'animation (slider, menu mobile, panier en AJAX)
├── admin/
│   ├── login.php             # Formulaire de connexion sécurisé pour l'administrateur
│   └── dashboard.php         # Tableau de bord complet de gestion des articles
└── uploads/                  # Dossier créé automatiquement pour stocker les images téléversées
```

---

## ⚙️ Base de Données & Auto-Initialisation

Le projet utilise un système d'**initialisation automatique intelligente** développé dans le fichier `config.php` :
* Lors du premier chargement d'une page, le site tente de se connecter à votre serveur MySQL (`127.0.0.1`, utilisateur `root`, pas de mot de passe).
* Si la base de données `jaa_multiservice` n'existe pas, ou si elle est vide, le site **crée automatiquement** la base, les tables, et importe les 7 catégories initiales et 15 produits fictifs avec des images haute définition.
* Le compte administrateur initial est également inséré automatiquement.

---

## 🔐 Espace Administration

Vous pouvez gérer les articles du site depuis le panneau d'administration.

* **URL d'accès :** `http://localhost/jaa-multiservice/admin/`
* **Identifiants par défaut :**
  * **Utilisateur :** `admin`
  * **Mot de passe :** `admin123`

### Fonctionnalités de l'Admin :
1. **Ajouter un produit :**
   * Remplissez le nom, le prix, la catégorie, et la description.
   * Cochez **"Mettre en vedette"** pour que le produit s'affiche dans le grand diaporama (Slider) de la page d'accueil.
   * **Image :** Vous pouvez soit coller un lien direct d'image existant sur le web (ex: `https://images.unsplash.com/...`), soit téléverser directement un fichier image depuis votre ordinateur (stocké localement dans le dossier `uploads/`).
2. **Supprimer un produit :**
   * Un simple clic sur le bouton rouge **"Supprimer"** retire instantanément le produit de la base de données.

---

## 🔄 Mécanisme d'Auto-Correction (Mot de passe)

Le script `test_db.php` a été créé pour résoudre les incompatibilités potentielles de chiffrement des mots de passe entre différentes versions de serveurs locaux (WampServer). 
Si la connexion échoue en indiquant un mauvais mot de passe :
1. Accédez à `http://localhost/jaa-multiservice/test_db.php`.
2. Le script regénère un mot de passe compatible avec votre version locale de PHP et répare la base de données instantanément.

---

## 🌟 Fonctionnalités Clés du Site

* **Panier AJAX fluide :** Lorsque vous cliquez sur le bouton d'ajout rapide (`+` ou panier), le produit est ajouté en arrière-plan sans recharger la page. Le badge dans le menu se met à jour et une notification verte (Toast) s'affiche.
* **Slider interactif :** La page d'accueil affiche un slider automatique qui change d'image toutes les 5 secondes, avec des flèches directionnelles de contrôle.
* **Filtres intelligents :** Dans chaque catégorie, vous pouvez filtrer les articles par nom ou les trier par prix croissant/décroissant.
