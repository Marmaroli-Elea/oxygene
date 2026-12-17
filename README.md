# Oxygène — Site e-commerce outdoor

> **Explorez autrement.**
> Site e-commerce de la marque française de vêtements et d'accessoires outdoor Oxygène.

Projet réalisé dans le cadre du partiel MyDigitalSchool — *Sujet 1 : Oxygène*.

**Le brief :** moderniser l'image d'une marque outdoor créée il y a une dizaine d'années, pour séduire les 18–30 ans (Instagram, TikTok, collaborations, fidélité) sans perdre la clientèle historique des 40–60 ans.

---

## Sommaire
1. [Fonctionnalités](#fonctionnalités)
2. [Technologies](#technologies)
3. [Installation](#installation)
4. [Structure du projet](#structure-du-projet)
5. [Base de données](#base-de-données)
6. [Parcours utilisateur](#parcours-utilisateur)
7. [Sécurité et RGPD](#sécurité-et-rgpd)
8. [Accessibilité et responsive](#accessibilité-et-responsive)
9. [Choix et partis pris](#choix-et-partis-pris)
10. [Utilisation de l'IA](#utilisation-de-lia)
11. [Sources et crédits](#sources-et-crédits)
12. [Pistes d'amélioration](#pistes-damélioration)

---

## Fonctionnalités

**Boutique**
- Catalogue en 3 catégories (Vêtements, Chaussures, Accessoires) et 11 sous-catégories, avec filtres
- Méga-menu au survol : sous-catégories et produit « À la une » chargés depuis la base
- Fiche produit :
  - galerie qui change selon la couleur choisie (face, dos, détail, porté) ;
  - choix couleur, taille et quantité ;
  - réassurance et accordéons d'informations ;
  - produits similaires
- Panier en session : modification des quantités, suppression, suggestions

**Tunnel de commande**
- Informations → Paiement → Vérification → Confirmation, avec une barre de progression en forme de sentier
- 3 modes de livraison : domicile 6,90 €, point relais 3,90 €, boutique gratuit. Livraison offerte dès 200 €
- Paiement **simulé**, avec aperçu de carte animé et fenêtre de confirmation
- Enregistrement de la commande en transaction et mise à jour des stocks

**Espace client**
- Inscription, connexion et déconnexion
- Historique des commandes et modification des informations personnelles
- Changement de mot de passe
- **Club Oxygène** (fidélité) : 1 € dépensé = 1 point. Paliers Explorateur (0), Aventurier (200) et Sommet (500), avec une carte de membre animée

**Contenus**
- Accueil :
  - hero 3D ;
  - produits mis en avant ;
  - bandeau défilant ;
  - expertise ;
  - Club ;
  - appel à l'action
- À propos :
  - valeurs en cartes 3D ;
  - frise chronologique ;
  - équipe ;
  - communauté #ExplorezAutrement ;
  - témoignages en carrousel ;
  - FAQ
- Contact : formulaire enregistré en base, avec anti-spam
- Inscription à la newsletter
- Informations légales : CGU, CGV, mentions légales, confidentialité, cookies

**Animations**
- Paysage de montagne **3D en WebGL**, codé sans librairie, dans les en-têtes de page
- Cartes qui se retournent en 3D, badges rotatifs, textes défilants, menu mobile qui s'ouvre en cercle
- Toutes les animations sont désactivées si l'utilisateur a activé « réduire les animations » dans son système

---

## Technologies

| Domaine | Technologie |
|---|---|
| Front | HTML5, CSS3 (variables, Grid, Flexbox, 3D, `:has()`), JavaScript vanilla, WebGL |
| Back | PHP 8.3 (PDO), sans framework |
| Base de données | MariaDB 11 |
| Environnement | Docker : Apache + PHP, MariaDB, phpMyAdmin |
| Versionnement | Git / GitHub |
| Maquette | Claude Design |

Aucune librairie ni framework externe : tout est codé à la main.

---

## Installation

### Prérequis
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- Git

### Étapes
```bash
# 1. Cloner le dépôt
git clone https://github.com/Marmaroli-Elea/oxygene.git
cd oxygene

# 2. Créer le fichier d'environnement
cp .env.example .env        # sous Windows : copy .env.example .env
```
3. Ouvrir `.env` et **renseigner les mots de passe** de la base de données. Ils sont vides dans `.env.example`.

```bash
# 4. Lancer les conteneurs
docker compose up -d --build
```

5. Attendre une vingtaine de secondes, le temps que MariaDB démarre, puis ouvrir :
   - **le site :** http://localhost:8090
   - **phpMyAdmin :** http://localhost:8091

Au premier lancement, les scripts du dossier `db/` créent automatiquement les tables et les données de démonstration.

### Tester une commande
- Créer un compte depuis la page **Compte**, ou commander sans compte.
- Le paiement est simulé : n'importe quel numéro de carte de 16 chiffres, une date future et un CVC de 3 chiffres suffisent. **[à vérifier selon ta validation JS]**

### Commandes utiles
```bash
docker compose down          # arrêter (les données sont conservées)
docker compose up -d         # relancer
```
⚠️ `docker compose down -v` **supprime la base de données**. À n'utiliser que pour repartir de zéro.

---

## Structure du projet
```
oxygene/
├── docker-compose.yml
├── docker/php/Dockerfile          # PHP 8.3 + Apache + pdo_mysql
├── .env.example                   # modèle des variables d'environnement
├── db/
│   ├── 01_catalogue.sql           # catégories, produits, variantes
│   ├── 02_commandes.sql           # clients, commandes, paiements, newsletter, contact
│   └── 03_images.sql              # chemins des photos produits
└── public/                        # racine du site
    ├── includes/
    │   ├── init.php               # session + connexion + fonctions
    │   ├── db.php                 # connexion PDO
    │   ├── functions.php          # fonctions métier (produits, panier, commande...)
    │   ├── header.php / footer.php
    │   ├── hero.php               # en-tête de page avec paysage 3D
    │   ├── product-card.php       # carte produit réutilisable
    │   └── etapes.php             # barre de progression du tunnel
    ├── assets/
    │   ├── css/style.css
    │   ├── js/                    # terrain.js (WebGL), produit.js, commande.js, menu.js...
    │   ├── fonts/                 # Montserrat (hébergée en local)
    │   └── img/
    ├── index.php                  # accueil
    ├── categorie.php              # catalogue
    ├── produit.php                # fiche produit
    ├── panier.php / panier-action.php
    ├── commande.php / confirmation.php
    ├── compte.php / deconnexion.php
    ├── a-propos.php / contact.php / legal.php
    └── newsletter-action.php
```

---

## Base de données

| Table | Rôle |
|---|---|
| `categories`, `sous_categories` | Arborescence du catalogue |
| `produits` | Fiche produit (nom, description, caractéristiques, guide des tailles) |
| `variantes` | Déclinaisons couleur × taille, avec prix, TVA et **stock** |
| `images_produits` | Photos par variante (face, dos, détail, porté) |
| `clients` | Comptes clients (mot de passe haché) |
| `commandes`, `lignes_commande` | Commandes et leurs articles |
| `paiements` | Paiements (seulement les 4 derniers chiffres de la carte) |
| `expeditions` | Suivi de livraison |
| `newsletter` | Inscriptions (e-mail unique) |
| `messages_contact` | Messages du formulaire de contact |

Le stock et le prix sont portés par la **variante**, pas par le produit : une veste peut être en rupture en M et disponible en L.

---

## Parcours utilisateur
1. Le visiteur arrive sur l'accueil et découvre les **produits mis en avant**.
2. Il ouvre une **fiche produit**, choisit sa couleur et sa taille, et **ajoute au panier**.
3. Des **produits similaires** lui sont proposés.
4. Dans le **panier**, il ajuste les quantités et valide.
5. Il saisit ses **informations** : nom, e-mail, adresse, mode de livraison.
6. Il saisit ses **coordonnées bancaires**.
7. Il **vérifie** sa commande, puis **confirme le paiement**.
8. La page de **confirmation** affiche le numéro de commande (`OXY-2026-00001`).

---

## Sécurité et RGPD
- **Injections SQL :** toutes les requêtes passent par des requêtes préparées PDO.
- **Failles XSS :** toutes les données affichées sont échappées avec `htmlspecialchars` (fonction `e()`).
- **CSRF :** un jeton est vérifié sur chaque formulaire.
- **Mots de passe :** hachés avec `password_hash` et jamais stockés en clair. La session est régénérée à la connexion.
- **Commandes :** l'enregistrement se fait en **transaction**. Si le stock est insuffisant, rien n'est enregistré.
- **Paiement :** il est simulé. Le numéro de carte complet n'est **jamais envoyé au serveur** : les champs carte n'ont pas d'attribut `name`, et seuls les 4 derniers chiffres sont conservés, comme l'exige la norme PCI DSS.
- **Anti-spam :** un champ piège invisible (honeypot) protège le formulaire de contact.
- **Redirections :** après chaque envoi de formulaire, on redirige (Post/Redirect/Get), ce qui évite les doublons au rechargement.
- **Données personnelles :**
  - case de consentement RGPD sur le formulaire de contact ;
  - politique de confidentialité ;
  - un seul cookie, technique : la session ;
  - polices hébergées en local, donc aucun appel à Google.
- **Secrets :** les identifiants sont dans `.env`, exclu du dépôt par `.gitignore`.

---

## Accessibilité et responsive
- HTML sémantique : `header`, `nav`, `main`, `footer`, `fieldset`/`legend`, `details`/`summary`, `dialog`.
- Attributs ARIA : `aria-label`, `aria-current`, `aria-expanded`, `aria-live` pour les messages et le carrousel.
- Navigation au clavier : le méga-menu s'ouvre avec Tab (`:focus-within`), le menu mobile se ferme avec Échap, et le focus est visible.
- Textes alternatifs sur les images, et contrastes conformes à la palette.
- `prefers-reduced-motion` est respecté.
- Le site est responsive, des grands écrans au mobile (375 px), avec un menu burger.

---

## Choix et partis pris
- **Ancienneté :** le sujet indique environ 15 ans. J'ai choisi **10 ans** (création en 2016), pour rester cohérente avec la maquette et le récit de marque (« 10 ans d'expertise outdoor »).
- **Noms des produits :** chaque nom évoque le souffle, le terrain ou le mouvement (Crête, Braise, Souffle, Vallon, Escapade…), en écho au nom « Oxygène ».
- **Paiement simulé :** un vrai paiement demanderait un prestataire certifié (Stripe, PayPal…). La structure de la table `paiements` est prête à l'accueillir.
- **Palette :** Brume `#C9DBF2`, Vert `#6B7330`, Beige `#F2DEC4`, Sable `#AA8A66`, Brun `#40271E`.
- **Typographie :** Montserrat, hébergée en local.

---

## Utilisation de l'IA
Conformément aux consignes, voici comment l'IA a été utilisée sur ce projet : **[à ajuster selon ce que tu veux déclarer]**

- **Claude (Anthropic) :**
  - aide à la conception de la maquette ;
  - accompagnement pendant le développement : structure du projet, génération d'une partie du code PHP, CSS et JS pour certaines fonctionnalités, aide au débogage, aide à la rédaction de cette documentation.
- **Chatgpt (OpenAI) :** génération des visuels produits, à partir de mes mockups.

J'ai défini les choix (arborescence, base de données, parcours utilisateur, direction artistique) et je me suis occupée de l'intégration, des tests, des corrections et des ajustements visuels.

---

## Sources et crédits
- **Police :** [Montserrat](https://fonts.google.com/specimen/Montserrat), licence SIL Open Font License
- **Visuels produits :** générés par IA (Gemini) à partir de mockups réalisés pour le projet
- **Photos d'illustration :** [Unsplash](https://unsplash.com) / [Pexels](https://www.pexels.com) **[à vérifier, liste tes photos]**
- **Icônes, paysage 3D, logo :** créations originales pour le projet

Oxygène est une **marque fictive**. Les coordonnées, les personnes et les témoignages présentés sur le site sont inventés.

---

## Pistes d'amélioration
- Back-office pour gérer les produits, les stocks et les commandes
- Vrai paiement (Stripe) et e-mails transactionnels (confirmation, expédition)
- Recherche, filtres par prix ou par taille, et tri
- Liste d'envies et avis clients
- Utilisation réelle des points de fidélité (réductions)
- Mise en ligne sur un hébergeur PHP/MySQL

---

**Autrice :** Elea Marmaroli **[à vérifier]** — MyDigitalSchool, 2026