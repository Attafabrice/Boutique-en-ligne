h<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Boutique en ligne (Laravel 10)

Application de boutique en ligne construite avec Laravel 10 :

- Catalogue produits (catégories, recherche, filtres, pagination)
- Gestion de panier (ajout, mise à jour quantités, suppression, vérification stock)
- Commandes côté client (checkout, historique, détail, annulation)
- Back-office admin (produits, catégories, utilisateurs, commandes)
- Authentification (inscription, login/logout, comptes actifs/inactifs, reset mot de passe)
- Simulation de moyens de paiement (Wave, MTN, Orange, carte bancaire)

## Installation

- **Cloner le projet**, puis installer les dépendances :

```bash
composer install
cp .env.example .env   # si besoin
php artisan key:generate
```

- **Configurer la base de données** dans `.env` :

```env
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

# Code requis pour créer un compte admin via l'inscription
ADMIN_REGISTER_CODE=Votre code secret ici !
```

- **Lancer les migrations et les seeders** :

```bash
php artisan migrate --seed
```

Cela crée :

- des catégories et quelques produits de démo,
- un client `client@test.com` (mot de passe `password`),
- un admin `admin@blog.com` (mot de passe `password`).

- **Démarrer le serveur** :

```bash
php artisan serve
```

Puis ouvrir `http://localhost:8000`.

## Fonctionnalités principales

- **Côté client**
  - Navigation dans le catalogue (`/products`)
  - Détail produit, ajout au panier (connexion requise)
  - Panier: mise à jour quantités, vérification stock, gestion produits indisponibles
  - Checkout (`/checkout`) avec choix du moyen de paiement (simulation)
  - Historique des commandes (`/orders`), détail (`/orders/{order}`), annulation si `en_attente`

- **Côté admin** (`/admin`)
  - Tableau de bord avec quelques métriques
  - CRUD produits (images, activation/désactivation)
  - CRUD catégories
  - Gestion utilisateurs (rôle admin/client, activation/désactivation)
  - Suivi et mise à jour du statut des commandes

- **Auth**
  - Inscription (client ou admin avec `ADMIN_REGISTER_CODE`)
  - Connexion / déconnexion
  - Mot de passe oublié / réinitialisation par email
  - Page pour changer son mot de passe quand on est connecté

## Paiements

- Actuellement, le choix du moyen de paiement (Wave, MTN, Orange, carte bancaire) est intégré au checkout et stocké sur la commande (`payment_method`, `payment_status`, `payment_reference`).
- Le paiement est **simulé** : `payment_status` est mis à `paid`. L’intégration réelle avec les APIs des fournisseurs pourra être ajoutée plus tard (webhooks, callbacks, etc.).

## Tests

Pour lancer les tests :

```bash
php artisan test
```

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
