# PLAN D'ACTION DÉTAILLÉ - ÉTAPE PAR ÉTAPE

## 📋 VUE D'ENSEMBLE

Ce document est votre **roadmap de développement**. Suivez-le étape par étape, sans sauter d'étapes.

**Durée estimée totale :** 3-4 semaines (à votre rythme)

**Prérequis techniques :**
- ✅ Laravel 12 installé
- ✅ MySQL configuré (barber_booking_cl)
- ✅ Composer installé
- ✅ Node.js et npm installés

---

## 🔧 PHASE 0 : CORRECTIONS ET PRÉPARATION (Jour 1-2)

### ⚠️ PROBLÈMES À CORRIGER D'ABORD

#### Problème 1 : Migration users dupliquée

**Fichiers en conflit :**
1. `database/migrations/0001_01_01_000000_create_users_table.php` (Laravel défaut)
2. `database/migrations/2025_12_20_061103_create_users_table.php` (Personnalisé)

**SOLUTION :**

**Étape 1.1 :** Supprimer la migration personnalisée
```bash
# Supprimer ce fichier
rm database/migrations/2025_12_20_061103_create_users_table.php
```

**Étape 1.2 :** Modifier la migration Laravel par défaut

Ouvrir `database/migrations/0001_01_01_000000_create_users_table.php` et remplacer :

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});
```

Par :

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('full_name', 120);
    $table->string('phone', 40);
    $table->string('email', 150)->nullable();
    $table->timestamps();

    // Index pour recherche rapide
    $table->index('phone');
    $table->index('email');
});
```

#### Problème 2 : Modèle User incohérent

**Étape 2 :** Modifier `app/Models/User.php`

Remplacer tout le contenu par :

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Model
{
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'full_name',
        'phone',
        'email'
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation : Un user a plusieurs réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
```

**IMPORTANT :** On retire `extends Authenticatable` car les users (clients) ne se connectent pas.

#### Problème 3 : Faute d'orthographe dans le modèle

**Étape 3.1 :** Renommer le fichier
```bash
# Renommer Avaibilities.php en Availability.php
mv app/Models/Avaibilities.php app/Models/Availability.php
```

**Étape 3.2 :** Créer le bon modèle `app/Models/Availability.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Availability extends Model
{
    use HasFactory;

    /**
     * Nom de la table (au pluriel)
     */
    protected $table = 'availabilities';

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'is_booked'
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'date' => 'date',
        'is_booked' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation : Une disponibilité peut avoir une réservation
     */
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }

    /**
     * Scope : Seulement les disponibilités libres
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_booked', false);
    }

    /**
     * Scope : Seulement les disponibilités futures
     */
    public function scopeFuture($query)
    {
        return $query->where('date', '>=', Carbon::today());
    }
}
```

#### Problème 4 : Créer le modèle Reservation

**Étape 4 :** Créer `app/Models/Reservation.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'user_id',
        'availability_id',
        'status',
        'note'
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation : Une réservation appartient à un user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Une réservation appartient à une disponibilité
     */
    public function availability()
    {
        return $this->belongsTo(Availability::class);
    }

    /**
     * Scope : Seulement les réservations en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope : Seulement les réservations confirmées
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }
}
```

#### Problème 5 : Créer le modèle Admin

**Étape 5 :** Créer `app/Models/Admin.php`

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory;

    /**
     * Nom de la table
     */
    protected $table = 'admin';

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'username',
        'password'
    ];

    /**
     * Les attributs cachés lors de la sérialisation
     */
    protected $hidden = [
        'password'
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'password' => 'hashed', // Auto-hash du password
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
```

### 🌱 SEEDERS : Créer des données de test

#### Étape 6 : Créer le seeder pour Admin

**Commande :**
```bash
php artisan make:seeder AdminSeeder
```

**Fichier :** `database/seeders/AdminSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('password123') // À CHANGER en production
        ]);

        $this->command->info('✓ Admin créé : username=admin, password=password123');
    }
}
```

#### Étape 7 : Modifier DatabaseSeeder

**Fichier :** `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
```

### 🗄️ MIGRATION FINALE

**Étape 8 : Exécuter les migrations**

```bash
# Supprimer toutes les tables et recréer
php artisan migrate:fresh

# Créer les données de test
php artisan db:seed

# Vérification
php artisan tinker
>>> Admin::first()
# Devrait afficher l'admin créé
```

**Si erreur :** Lire attentivement le message et corriger.

### ✅ CHECKLIST DE FIN DE PHASE 0

- [ ] Migration users modifiée (full_name, phone, email)
- [ ] Modèle User sans Authenticatable
- [ ] Modèle Availability créé (sans faute)
- [ ] Modèle Reservation créé
- [ ] Modèle Admin créé
- [ ] Seeder Admin créé
- [ ] `php artisan migrate:fresh` fonctionne sans erreur
- [ ] `php artisan db:seed` crée l'admin
- [ ] 4 tables existent : admin, users, availabilities, reservations

---

## 🔐 PHASE 1 : AUTHENTIFICATION ADMIN (Jour 3-4)

### Objectif : Admin peut se connecter/déconnecter

#### Étape 1.1 : Configurer le Guard Admin

**Fichier :** `config/auth.php`

Ajouter dans `'guards'` :
```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    // NOUVEAU : Guard pour admin
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
],
```

Ajouter dans `'providers'` :
```php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    // NOUVEAU : Provider pour admin
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
],
```

#### Étape 1.2 : Créer le Middleware AdminAuth

**Commande :**
```bash
php artisan make:middleware AdminAuth
```

**Fichier :** `app/Http/Middleware/AdminAuth.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Vérifier que l'utilisateur est un admin connecté
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page');
        }

        return $next($request);
    }
}
```

#### Étape 1.3 : Enregistrer le Middleware

**Fichier :** `app/Http/Kernel.php` OU `bootstrap/app.php` (selon Laravel 12)

Dans Laravel 12, chercher où sont enregistrés les middleware et ajouter :

```php
'admin' => \App\Http\Middleware\AdminAuth::class,
```

#### Étape 1.4 : Créer le Contrôleur d'Authentification

**Commande :**
```bash
php artisan make:controller Admin/AuthController
```

**Fichier :** `app/Http/Controllers/Admin/AuthController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        // Si déjà connecté, rediriger vers dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        // Validation
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Tentative de connexion
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Bienvenue !');
        }

        // Échec
        return back()
            ->withErrors(['username' => 'Identifiants incorrects'])
            ->withInput($request->only('username'));
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Vous êtes déconnecté');
    }
}
```

#### Étape 1.5 : Créer les Routes

**Fichier :** `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Routes Admin - NON PROTÉGÉES (login)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Routes Admin - PROTÉGÉES (nécessite connexion)
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});
```

#### Étape 1.6 : Créer la Vue de Login

**Créer les dossiers :**
```bash
mkdir -p resources/views/admin/auth
```

**Fichier :** `resources/views/admin/auth/login.blade.php`

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Salon de Coiffure</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .checkbox-group input {
            margin-right: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .alert-success {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🔐 Connexion Admin</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
```

#### Étape 1.7 : Créer la Vue Dashboard

**Créer le dossier :**
```bash
mkdir -p resources/views/admin
```

**Fichier :** `resources/views/admin/dashboard.blade.php`

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>📊 Dashboard Admin</h2>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </div>

    <div class="container">
        <div class="welcome">
            <h1>✅ Connexion réussie !</h1>
            <p>Bienvenue {{ Auth::guard('admin')->user()->username }}</p>
            <p>Le système d'authentification fonctionne correctement.</p>
        </div>
    </div>
</body>
</html>
```

### 🧪 TESTS DE LA PHASE 1

**Test 1 : Accès au login**
```
1. Aller sur http://localhost:8000/admin/login
2. Voir le formulaire de connexion
```

**Test 2 : Connexion réussie**
```
1. Username : admin
2. Password : password123
3. Cliquer "Se connecter"
4. Redirection vers /admin/dashboard
5. Voir "Connexion réussie"
```

**Test 3 : Connexion échouée**
```
1. Username : wrong
2. Password : wrong
3. Voir message "Identifiants incorrects"
```

**Test 4 : Protection des routes**
```
1. Se déconnecter
2. Essayer d'accéder à http://localhost:8000/admin/dashboard
3. Redirection vers /admin/login
```

**Test 5 : Déconnexion**
```
1. Se connecter
2. Cliquer "Déconnexion"
3. Redirection vers /admin/login
4. Message "Vous êtes déconnecté"
```

### ✅ CHECKLIST DE FIN DE PHASE 1

- [ ] Guard admin configuré dans config/auth.php
- [ ] Middleware AdminAuth créé et enregistré
- [ ] AuthController créé avec login/logout
- [ ] Routes admin configurées (protégées et publiques)
- [ ] Vue login créée et stylée
- [ ] Vue dashboard créée
- [ ] TOUS les tests passent

---

## 📅 PHASE 2 : GESTION DES DISPONIBILITÉS (Jour 5-8)

### Objectif : Admin peut créer/voir/supprimer ses disponibilités

**À SUIVRE...**

Ce plan d'action continuera avec les phases suivantes dans d'autres sessions.

---

## 🎯 RÉSUMÉ DE CETTE PREMIÈRE PARTIE

### Ce que vous avez fait

1. ✅ Corrigé les problèmes de base de données
2. ✅ Créé tous les modèles Eloquent proprement
3. ✅ Configuré l'authentification admin
4. ✅ Créé les vues de login et dashboard

### Ce que vous avez appris

- Migrations Laravel
- Modèles Eloquent et relations
- Système d'authentification multi-guards
- Middleware personnalisés
- Routes protégées
- Blade templating
- Validation de formulaires

### Prochaines étapes

Quand vous serez prêt, on continuera avec :
- **Phase 2 :** Gestion des disponibilités (CRUD complet)
- **Phase 3 :** Interface publique de réservation
- **Phase 4 :** Gestion des réservations admin
- **Phase 5 :** Notifications email
- **Phase 6 :** Améliorations UX

**Bon courage ! 🚀**
