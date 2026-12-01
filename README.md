# Les salles fermées

## Travail réalisé en groupe

- CODJO Axelle
- ADEROMOU Exauce
- DANGNIVO Stefan
- OKANLAWON Dontoi's

## Besoin fonctionnel

L'application doit permettre à un administrateur de fermer temporairement une
salle en indiquant un motif : travaux, panne, inondation, maintenance, etc.

Une salle fermée ne peut pas être utilisée pour programmer ou déplacer un
cours. Un administrateur peut la rouvrir lorsqu'elle redevient disponible.

## Règles métier

- Un administrateur peut fermer une salle avec un motif obligatoire.
- Un administrateur peut consulter la liste des salles fermées.
- Un administrateur peut rouvrir une salle.
- Un professeur ne peut pas programmer un cours dans une salle fermée.
- Un professeur ne peut pas déplacer son cours dans une salle fermée.
- Un professeur ne peut pas fermer ou rouvrir une salle.
- Un étudiant ne peut pas fermer ou rouvrir une salle.
- Une salle déjà fermée ne peut pas être fermée une deuxième fois.
- Le motif de fermeture est obligatoire et limité à 1000 caractères.

## Tests fonctionnels

Les dix scénarios sont regroupés dans un seul fichier :

```text
tests/Feature/Admin/ClosedRoomTest.php
```

Les tests couvrent :

1. fermeture d'une salle par un administrateur avec un motif ;
2. affichage de la liste des salles fermées ;
3. réouverture d'une salle par un administrateur ;
4. interdiction pour un professeur de fermer une salle ;
5. interdiction pour un étudiant de fermer une salle ;
6. interdiction pour un professeur de rouvrir une salle ;
7. interdiction pour un étudiant de rouvrir une salle ;
8. interdiction de programmer un cours dans une salle fermée ;
9. interdiction de déplacer un cours dans une salle fermée ;
10. obligation de renseigner le motif de fermeture.

Lancer uniquement ces tests :

```bash
php artisan test tests/Feature/Admin/ClosedRoomTest.php
```

Lancer toute la suite :

```bash
php artisan test
```

## Organisation du code

### Modèle

Fichier :

```text
app/Models/ClosedRoom.php
```

Le modèle représente une salle fermée et contient :

- `room` : la salle concernée ;
- `reason` : le motif de fermeture.

### Migration

Fichier :

```text
database/migrations/2026_12_01_000000_create_closed_rooms_table.php
```

La table `closed_rooms` contient :

- `room`, avec une contrainte d'unicité ;
- `reason` ;
- les dates de création et de modification.

### Factory

Fichier :

```text
database/factories/ClosedRoomFactory.php
```

La factory fournit des données de test pour une salle et un motif.

### Contrôleur

Fichier :

```text
app/Http/Controllers/Admin/ClosedRoomController.php
```

Le contrôleur contient trois actions :

- `index()` affiche les salles fermées ;
- `store()` valide et enregistre une fermeture ;
- `destroy()` supprime la fermeture et rouvre la salle.

### Routes

Fichier :

```text
routes/web.php
```

Routes utilisées :

```php
Route::get('/', [ClosedRoomController::class, 'index'])
    ->name('admin.rooms.index');

Route::post('/', [ClosedRoomController::class, 'store'])
    ->name('admin.rooms.store');

Route::delete('/{closedRoom}', [ClosedRoomController::class, 'destroy'])
    ->name('admin.rooms.destroy');
```

Ces routes sont protégées par le droit `manage-rooms`, réservé aux
administrateurs.

### Autorisation

Fichier :

```text
app/Providers/AppServiceProvider.php
```

Règle d'autorisation :

```php
Gate::define(
    'manage-rooms',
    fn (User $user): bool => $user->isAdmin(),
);
```

Le middleware refuse automatiquement l'accès aux professeurs et aux
étudiants avec une réponse HTTP `403`.

### Blocage des cours

Fichier :

```text
app/Http/Requests/CourseRequest.php
```

Après la validation générale du formulaire, le code vérifie si la salle est
fermée :

```php
if (ClosedRoom::query()
    ->where('room', $this->string('room'))
    ->exists()
) {
    $validator->errors()->add(
        'room',
        'Cette salle est actuellement fermée.',
    );
}
```

Cette vérification est exécutée lors de la création et de la modification
d'un cours. Elle empêche donc à la fois la programmation et le déplacement
vers une salle fermée.

## Interface administrateur

Vue :

```text
resources/views/admin/closed-rooms/index.blade.php
```

La page permet de :

- choisir une salle ;
- saisir le motif de fermeture ;
- consulter les salles actuellement fermées ;
- cliquer sur « Rouvrir » pour libérer une salle.

Le lien « Salles fermées » est visible dans la navigation uniquement pour les
administrateurs :

```text
resources/views/partials/navigation.blade.php
```

## Vérification manuelle

1. Se connecter avec un compte administrateur.
2. Ouvrir « Salles fermées ».
3. Fermer une salle avec le motif « Travaux ».
4. Vérifier que la salle apparaît dans la liste.
5. Se connecter avec un compte professeur.
6. Essayer de programmer un cours dans cette salle.
7. Vérifier que le formulaire affiche l'erreur :
   `Cette salle est actuellement fermée.`
8. Essayer de déplacer un cours dans cette salle.
9. Vérifier que l'opération est refusée.
10. Revenir avec le compte administrateur et rouvrir la salle.
11. Vérifier qu'un cours peut de nouveau y être programmé.

## Commandes utiles

Appliquer les migrations :

```bash
php artisan migrate
```

Vérifier la syntaxe des fichiers PHP :

```bash
php -l app/Models/ClosedRoom.php
php -l app/Http/Controllers/Admin/ClosedRoomController.php
php -l app/Http/Requests/CourseRequest.php
```

Afficher les routes de gestion des salles :

```bash
php artisan route:list --path=admin/rooms
```

## Résultat attendu

La fonctionnalité est correcte lorsque les dix tests de
`ClosedRoomTest.php` passent et que la suite complète ne contient aucune
régression.
