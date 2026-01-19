# Architecture du Projet KINGABWA

## Table des Matières
1. [Introduction](#1-introduction)
2. [Structure du Projet](#2-structure-du-projet)
3. [Architecture MVC](#3-architecture-mvc)
4. [Composants Principaux](#4-composants-principaux)
    - [Autoloader](#41-autoloader)
    - [Routeur](#42-routeur)
    - [Contrôleur](#43-contrôleur)
    - [Modèle](#44-modèle)
    - [Vue](#45-vue)
5. [Cycle de Vie d'une Requête](#5-cycle-de-vie-dune-requête)
6. [Guide d'Implémentation](#6-guide-dimplémentation)
    - [Créer une Nouvelle Route](#61-créer-une-nouvelle-route)
    - [Créer un Contrôleur](#62-créer-un-contrôleur)
    - [Créer une Vue](#63-créer-une-vue)
    - [Interagir avec la Base de Données](#64-interagir-avec-la-base-de-données)
7. [Sécurité et Bonnes Pratiques](#7-sécurité-et-bonnes-pratiques)
8. [Évolutions Futures](#8-évolutions-futures)

---

## 1. Introduction

Ce document détaille l'architecture technique du projet **KINGABWA**. 
Le projet repose sur une architecture **MVC (Modèle-Vue-Contrôleur)** personnalisée, écrite en PHP natif (sans framework externe lourd).
L'objectif de cette architecture est de fournir une base légère, modulaire et maintenable pour le développement d'applications web, en séparant clairement la logique métier, l'accès aux données et l'interface utilisateur.

Les choix techniques privilégient :
- **Simplicité** : Pas de dépendances complexes, tout est compréhensible et modifiable.
- **Performance** : Chargement uniquement des classes nécessaires.
- **Organisation** : Structure de dossiers claire respectant les standards modernes (PSR-4).

---

## 2. Structure du Projet

L'arborescence du projet est organisée comme suit :

```
/ (Racine)
├── core/                   # Cœur du framework (classes système)
│   ├── config/             # Configuration (Base de données, etc.)
│   ├── controllers/        # (Obsolète/Legacy - voir App/Controllers)
│   ├── middleware/         # Middlewares (Gestion des requêtes)
│   ├── models/             # Modèles de base
│   ├── router/             # Traits et logique du routeur (Get, Post, etc.)
│   ├── routers/            # Fichiers de définition des routes
│   ├── Autoloader.php      # Chargement automatique des classes
│   ├── Controller.php      # Classe parente des contrôleurs
│   ├── Model.php           # Classe parente des modèles
│   └── Router.php          # Gestionnaire des routes
├── views/                  # Fichiers de rendu (HTML/PHP)
├── index.php               # Point d'entrée unique de l'application
└── ...
```

### Description des Dossiers
- **`core/`** : Contient toute la logique infra-structurelle. C'est le "moteur" de l'application.
- **`views/`** : Contient les templates d'affichage. Les contrôleurs chargent ces fichiers pour générer la réponse HTML.
- **`index.php`** : Reçoit toutes les requêtes HTTP. Il initialise l'environnement, l'autoloader, et lance le routeur.

---

## 3. Architecture MVC

Le projet suit strictement le patron de conception **Modèle-Vue-Contrôleur**.

### M (Modèle)
Le Modèle est responsable de la gestion des données et de la logique métier.
Il interagit avec la base de données pour créer, lire, mettre à jour ou supprimer des enregistrements (CRUD).
Dans notre architecture, tous les modèles héritent de `Core\Model`.

### V (Vue)
La Vue est responsable de l'affichage des données à l'utilisateur.
Elle ne doit contenir aucune logique métier complexe, seulement de l'affichage (boucles, conditions simples, échos).
Les vues sont situées dans le dossier `views/`.

### C (Contrôleur)
Le Contrôleur agit comme chef d'orchestre.
1. Il reçoit la requête du routeur.
2. Il demande des données au Modèle.
3. Il traite ces données (logique applicative).
4. Il envoie le résultat à la Vue.
Tous les contrôleurs héritent de `Core\Controller`.

---

## 4. Composants Principaux

### 4.1 Autoloader
**Fichier :** `core/Autoloader.php`

L'Autoloader permet de charger automatiquement les classes PHP sans avoir besoin de faire des `require` manuels partout.
Il implémente une logique compatible **PSR-4**.

- Namespace **`Core\`** -> pointe vers le dossier `/core`
- Namespace **`App\`** -> pointe vers la racine du projet

```php
// Exemple d'utilisation interne
Core\Autoloader::register();
```

### 4.2 Routeur
**Fichier :** `core/Router.php`, `core/router/*`

Le Routeur analyse l'URL demandée (`$_SERVER['REQUEST_URI']`) et la méthode HTTP (`GET`, `POST`, etc.) pour déterminer quelle fonction ou quel contrôleur exécuter.

Il utilise des **Traits** (`Get`, `Post`, `Put`, `Delete`) situés dans `core/router/` pour organiser son code.

**Fonctionnalités :**
- Support des verbes HTTP standards.
- Appel de fonctions anonymes (Closures).
- Appel de méthode de contrôleur via chaîne de caractères (ex: `UserController@index`).

### 4.3 Contrôleur
**Fichier :** `core/Controller.php`

Classe abstraite que tous les contrôleurs de l'application doivent étendre. Elle fournit des méthodes utilitaires communes.

**Méthodes Clés :**
- `render(string $view, array $data = [])` : Charge un fichier de vue et lui passe des données. Utilise `extract()` pour transformer le tableau de données en variables.
- `json($data, int $status = 200)` : Envoie une réponse au format JSON (utile pour les API) et arrête l'exécution.

### 4.4 Modèle
**Fichier :** `core/Model.php`

Classe abstraite pour l'accès aux données. Elle initialise une connexion à la base de données via `Core\Config\Database`.

**Attributs :**
- `$table` : Définit le nom de la table associée au modèle.
- `$db` : Instance de la connexion BDD.

**Méthodes de base :**
- `all()` : Récupère toutes les lignes de la table.
- `find($id)` : Récupère une entrée par son ID.

### 4.5 Vue
Les vues sont de simples fichiers PHP.
Elles reçoivent les variables extraites par le contrôleur.

**Exemple :**
Si le contrôleur fait `$this->render('users/show', ['name' => 'John'])`, la vue aura accès à la variable `$name`.

---

## 5. Cycle de Vie d'une Requête

Voici le chemin parcouru par une requête typique (ex: `GET /users/1`) :

1.  **Entrée (`index.php`)** : Le serveur web redirige la requête vers `index.php`.
2.  **Initialisation** :
    - Définition des constantes (ex: `ROOT`).
    - Chargement de l'`Autoloader`.
3.  **Chargement des Routes** : Inclusion de `core/routers/index.php` où les routes sont définies.
4.  **Exécution du Routeur (`$router->run()`)** :
    - Le routeur compare l'URL `/users/1` avec ses routes enregistrées.
    - Il trouve une correspondance (ex: `'App\Controllers\UserController@show'`).
5.  **Instanciation du Contrôleur** :
    - La classe `App\Controllers\UserController` est chargée automatiquement.
    - Une instance est créée.
6.  **Exécution de l'Action** :
    - La méthode `show()` du contrôleur est appelée.
7.  **Logique Métier** :
    - Le contrôleur appelle le modèle `User` pour chercher l'utilisateur ID 1 en BDD.
8.  **Rendu** :
    - Le contrôleur appelle `$this->render('users/show', [...])`.
    - La vue est générée et envoyée au navigateur.

---

## 6. Guide d'Implémentation

### 6.1 Créer une Nouvelle Route

Ouvrez `core/routers/index.php` et ajoutez votre route :

```php
// Route simple avec closure
$router->get('/nouvelle-page', function() {
    echo "Bonjour !";
});

// Route vers un contrôleur
$router->get('/produits', 'App\Controllers\ProductController@index');
```

Soignez l'ordre des routes : les routes statiques spécifiques doivent souvent être définies avant les routes dynamiques génériques si le système de regex est simple.

### 6.2 Créer un Contrôleur

Créez un fichier dans un dossier approprié (ex: `controllers/ProductController.php`). Assurez-vous de respecter les namespaces.

```php
<?php
namespace App\Controllers; // Ou Core\Controllers selon votre structure

use Core\Controller;
use App\Models\Product; // Supposons que vous avez un modèle

class ProductController extends Controller
{
    public function index()
    {
        // Logique
        $productModel = new Product();
        $products = $productModel->all();

        // Rendu
        $this->render('products/index', [
            'products' => $products
        ]);
    }
}
```

### 6.3 Créer une Vue

Créez le fichier `views/products/index.php`.

```php
<h1>Liste des Produits</h1>

<ul>
    <?php foreach($products as $product): ?>
        <li><?= htmlspecialchars($product->name) ?></li>
    <?php endforeach; ?>
</ul>
```

### 6.4 Interagir avec la Base de Données

Créez un modèle `models/Product.php` :

```php
<?php
namespace App\Models;

use Core\Model;

class Product extends Model
{
    protected $table = 'products';
}
```

Vous pouvez ensuite ajouter des méthodes personnalisées :
```php
public function findActive()
{
    return $this->db->query("SELECT * FROM {$this->table} WHERE active = 1")->fetchAll();
}
```

---

## 7. Sécurité et Bonnes Pratiques

Pour garantir la sécurité de l'application Kingabwa, respectez ces règles :

1.  **Injections SQL** : Ne jamais insérer de variables directement dans les requêtes SQL. Utilisez toujours les **requêtes préparées** via la classe `Database`.
    *   *Mauvais* : `query("SELECT * FROM users WHERE id = $id")`
    *   *Bon* : `query("SELECT * FROM users WHERE id = ?", [$id])`

2.  **XSS (Cross-Site Scripting)** : Échappez toujours les données affichées dans les vues.
    *   Utilisez `htmlspecialchars($variable)` pour tout contenu provenant de l'utilisateur ou de la BDD.

3.  **CSRF** : Pour les formulaires (`POST`), implémentez un système de jeton (token) CSRF pour vérifier que la requête vient bien de votre site.

4.  **Validation des Données** : Ne faites jamais confiance aux données reçues (`$_POST`, `$_GET`). Validez et nettoyez-les dans le contrôleur avant de les utiliser.

5.  **Mots de Passe** : Ne stockez jamais de mots de passe en clair. Utilisez `password_hash()` pour les créer et `password_verify()` pour les vérifier.

---

## 8. Évolutions Futures

Pistes d'amélioration pour l'architecture :

-   **Middleware** : Implémenter un système de middleware complet pour gérer l'authentification avant d'arriver au contrôleur.
-   **Moteur de Template** : Intégrer un moteur comme Twig pour simplifier les vues et sécuriser l'XSS automatiquement.
-   **Injection de Dépendance** : Améliorer le conteneur de services pour injecter automatiquement les dépendances dans les contrôleurs.
-   **Gestionnaire d'Erreurs** : Une page d'erreur 404/500 personnalisée et un système de logs.

---
*Document généré automatiquement pour le projet KINGABWA.*
