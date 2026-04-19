# Corrections apportées au projet — Récapitulatif complet

## Bugs critiques corrigés

### 1. `ProfileController` — Route et gestion du mot de passe
**Fichier :** `app/Http/Controllers/Formateur/ProfileController.php`

- `show()` renvoyait vers la vue `formateur.profile.show` qui n'existe pas → corrigé en `formateur.profile`
- `update()` redirigeait vers `route('formateur.profile.show')` qui n'existe pas → corrigé en `route('formateur.profile')`
- `update()` n'acceptait pas le changement de mot de passe → ajout de la logique `password` + `confirmed` conditionnelle

---

### 2. `GroupesController::create()` — Collection mal passée à la vue
**Fichier :** `app/Http/Controllers/Admin/GroupesController.php`

- `create()` passait `Filiere::all()->groupBy('niveau')` (collection indexée par niveau)
- La vue appelait `$filieres->where('niveau', 1)` qui ne fonctionne pas sur une collection groupée
- **Corrigé** : passe maintenant `Filiere::orderBy('niveau')->orderBy('nom')->get()` (collection plate)

---

### 3. `GroupesController::update()` — Validation unique qui échoue sur soi-même
**Fichier :** `app/Http/Controllers/Admin/GroupesController.php`  
**Fichier créé :** `app/Http/Requests/UpdateGroupeRequest.php`

- `update()` utilisait `StoreGroupeRequest` avec `unique:groupes,code`
- En modifiant un groupe sans changer son code → erreur "code déjà pris"
- **Corrigé** : création de `UpdateGroupeRequest` qui ignore l'ID courant :
  ```php
  'code' => ['required', 'string', 'max:255', "unique:groupes,code,{$groupeId}"],
  ```

---

### 4. `SallesController::update()` — Même bug de validation unique
**Fichier :** `app/Http/Controllers/Admin/SallesController.php`  
**Fichier créé :** `app/Http/Requests/UpdateSalleRequest.php`

- Même problème : `update()` utilisait `StoreSalleRequest` avec `unique:salles,code`
- **Corrigé** : création de `UpdateSalleRequest` avec ignore de l'ID courant

---

### 5. Espace Stagiaire — Complètement absent
**Fichiers créés :**
- `app/Http/Controllers/Stagiaire/DashboardController.php`
- `resources/views/layouts/stagiaire.blade.php`
- `resources/views/stagiaire/dashboard.blade.php`
- Routes ajoutées dans `routes/web.php`

Le stagiaire était redirigé vers `/` (page publique) après connexion.  
Maintenant il a un espace dédié `/stagiaire` avec :
- Son emploi du temps affiché sous forme de grille calendrier
- Son groupe et filière affichés dans l'en-tête
- Layout vert distinct de l'espace formateur

---

### 6. `LoginController` — Stagiaire mal redirigé
**Fichier :** `app/Http/Controllers/Auth/LoginController.php`

- Le stagiaire était redirigé vers `/` → page publique sans espace personnel
- **Corrigé** : `'stagiaire' => '/stagiaire'` dans le match de redirection

---

### 7. `SeancesSeeder` — Conflits de créneaux
**Fichier :** `database/seeders/SeancesSeeder.php`

- L'ancien seeder créait des conflits (FRITET assigné à g202 ET g204 sur le même créneau/salle)
- **Réécrit** pour correspondre exactement à `ET_Formateur.pdf` et `ET_Groupe.pdf` sans aucun conflit

---

### 8. Export / Impression des emplois du temps
**Fichier :** `resources/views/partials/calendar-grid.blade.php`  
**Fichier :** `resources/css/app.css`

- Bouton "Exporter" ajouté dans l'en-tête de chaque grille calendrier
- CSS `@media print` ajouté pour masquer navigation/boutons et produire un rendu propre à l'impression

---

## Instructions d'installation

```bash
git clone <repo>
cd <projet>
cp .env.example .env
composer install
php artisan key:generate

# Configurer la base de données dans .env
php artisan migrate:fresh --seed

npm install && npm run build
php artisan serve
```

## Comptes de test

| Rôle       | Email                   | Mot de passe |
|------------|-------------------------|--------------|
| Admin      | admin@ofppt.ma          | password     |
| Formateur  | i.fritet@ofppt.ma       | password     |
| Formateur  | m.guelsa@ofppt.ma       | password     |
| Stagiaire  | stagiaire@ofppt.ma      | password     |
