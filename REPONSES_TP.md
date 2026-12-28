# Travaux pratiques

## Installation
```
composer create-project laravel/laravel gestion-produits
```
Copier le contenu de ce zip dans le projet (remplacer les fichiers existants), puis dans `.env` :
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```
```
cd gestion-produits
php artisan config:clear
php artisan migrate
php artisan serve
```
Application : http://127.0.0.1:8000/products

## Vérification du projet
```
php -v
composer -V
php artisan serve
```
Dossiers principaux : `app` (modèles, contrôleurs), `routes`, `resources/views`, `database`, `public`, `config`.

## Migration
```
php artisan migrate:status
```

## Tinker
```
php artisan tinker
use App\Models\Product;
Product::create(['name' => 'Souris', 'price' => 80, 'quantity' => 15]);
Product::create(['name' => 'Clavier', 'price' => 150, 'quantity' => 20]);
Product::create(['name' => 'Ecran', 'price' => 1200, 'quantity' => 4]);
Product::all();
$product = Product::where('name', 'Souris')->firstOrFail();
$product->update(['price' => 95]);
$product->delete();
Product::all();
Product::count();
Product::sum('quantity');
use Illuminate\Support\Facades\DB;
DB::select('SELECT * FROM products WHERE price > ?', [100]);
```

## Routes
```
php artisan route:list
```
| HTTP | URL | Méthode |
|---|---|---|
| GET | /products | index |
| GET | /products/create | create |
| POST | /products | store |
| GET | /products/{product} | show |
| GET | /products/{product}/edit | edit |
| PUT/PATCH | /products/{product} | update |
| DELETE | /products/{product} | destroy |

## CRUD depuis le navigateur
1. Ajouter : Ordinateur portable, 6500, 8.
2. Voir : vérifier le nom, le prix et la quantité.
3. Modifier : changer le prix et la quantité.
4. Supprimer : ajouter un produit de test, le supprimer et confirmer.
5. Persistance : arrêter le serveur (Ctrl+C), le relancer, vérifier la liste.

## Validation
| Test | Résultat attendu |
|---|---|
| Nom vide | refusé (required) |
| Prix négatif | refusé (min:0) |
| Quantité négative | refusée (min:0) |
| Quantité décimale | refusée (integer) |

Le formulaire HTML bloque ces saisies avant l'envoi ; le contrôleur les vérifie aussi côté serveur.
