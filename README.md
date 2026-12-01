# Les salles fermées

## Travail réalisé en groupe

Classe : **L3IRTAL1**

- CODJO Axelle
- ADEROMOU Exauce
- DANGNIVO Stefan
- OKANLAWON Dontoi's

## Consigne

- En tant qu'**administrateur**, je veux fermer une salle en indiquant un motif
  (travaux, panne, inondation…), pour qu'aucun cours n'y soit programmé.
- En tant qu'**administrateur**, je veux voir la liste des salles fermées.
- En tant qu'**administrateur**, je veux rouvrir une salle, pour qu'on puisse de
  nouveau y programmer des cours.
- En tant que **professeur**, je ne peux pas programmer un cours dans une salle
  fermée.
- En tant que **professeur**, je ne peux pas déplacer un de mes cours dans une
  salle fermée.
- En tant que **professeur** ou **étudiant**, je ne peux pas fermer ni rouvrir
  une salle.

## Tests

Les 10 scénarios sont regroupés dans :

```text
tests/Feature/Admin/ClosedRoomTest.php
```

Ils vérifient :

1. la fermeture d'une salle avec un motif ;
2. l'affichage des salles fermées ;
3. la réouverture d'une salle ;
4. l'interdiction de fermer une salle pour un professeur ;
5. l'interdiction de fermer une salle pour un étudiant ;
6. l'interdiction de rouvrir une salle pour un professeur ;
7. l'interdiction de rouvrir une salle pour un étudiant ;
8. l'interdiction de programmer un cours dans une salle fermée ;
9. l'interdiction de déplacer un cours dans une salle fermée ;
10. l'obligation de renseigner un motif.

Lancer les tests de la fonctionnalité :

```bash
php artisan test tests/Feature/Admin/ClosedRoomTest.php
```

Lancer tous les tests :

```bash
php artisan test
```

## Résultat attendu

Les 10 tests de `ClosedRoomTest.php` doivent réussir et aucune régression ne
doit apparaître dans la suite complète.
