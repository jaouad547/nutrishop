# NutriShop

Boutique e-commerce Laravel de compléments alimentaires (NutriShop), avec catalogue, panier, paiement Stripe (MAD) ou mode démo, espace client et administration.

## Prérequis

- PHP 8.3+
- Composer
- Node.js & npm
- SQLite (par défaut) ou MySQL

## Installation

```bash
composer setup
php artisan storage:link
php artisan db:seed
```

`composer setup` installe les dépendances, crée `.env`, génère la clé, migre la base et compile les assets.

## Comptes de démonstration

| Rôle   | Email                 | Mot de passe |
|--------|-----------------------|--------------|
| Admin  | admin@nutrishop.com   | password     |
| Client | client@nutrishop.com  | password     |

## Variables d'environnement

Copiez `.env.example` vers `.env` et configurez :

| Variable | Description |
|----------|-------------|
| `APP_LOCALE` | `en` (défaut) ou `fr` |
| `STRIPE_KEY` | Clé publique Stripe |
| `STRIPE_SECRET` | Clé secrète Stripe — si vide, le paiement en ligne utilise la page démo |
| `STRIPE_WEBHOOK_SECRET` | Secret webhook Stripe (optionnel) |
| `MAIL_MAILER` | `log` en dev, `smtp` en production |

Sans `STRIPE_SECRET`, les commandes « en ligne » redirigent vers une page de paiement démo.

## Développement

```bash
composer dev
```

Lance le serveur PHP, la queue, les logs (Pail) et Vite en parallèle.

## Tests

```bash
php artisan test
```

## Fonctionnalités

- Catalogue produits et assistant de choix (advisor)
- Panier et commande (livraison ou paiement en ligne)
- Paiement Stripe Checkout (MAD) ou mode démo
- Espace client (historique commandes, profil adresse/téléphone)
- Administration produits, catégories et commandes
- Internationalisation FR/EN (`lang/fr.json`, `lang/en.json`)
- E-mail de confirmation de commande
