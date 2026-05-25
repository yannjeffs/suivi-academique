# Suivi académique — Résumé des fonctionnalités

Contexte

Application de suivi académique composée d'un backend Laravel (suivi_academique_backend) et d'un frontend Angular (suivi-academique-frontend). Ce document synthétise les fonctionnalités observées dans le code source : contrôleurs, modèles, routes et composants.

Fichiers analysés (exemples)
- Backend : `app/Http/Controllers/AuthController.php`, `PersonnelController.php`, `FiliereController.php`, `NiveauController.php`, `UeController.php`, `EcController.php`, `SalleController.php`, `ProgrammationController.php`, `EnseigneController.php`
- Models : `app/Models/Personnel.php`, `Filiere.php`, `Niveau.php`, `Ue.php`, `Ec.php`, `Programmation.php`, `Salle.php`
- Routes : `routes/api.php`, `routes/web.php`
- Frontend : `src/app/app.routes.ts`, composants (`filiere`, `niveau`, `ue`, `ec`, `salle`, `inscription`), services (`auth.service.ts`, `filiere.service.ts`, `niveau.service.ts`)

Fonctionnalités principales

1. Authentification & gestion des sessions
- Enregistrement du personnel avec validation, hash du mot de passe, création de token via Sanctum (`AuthController::register`).
- Connexion avec vérification des identifiants, création d'un token avec expiration et envoi d'une notification par email (`AuthController::login`).
- Déconnexion : suppression du token actuel (`AuthController::logout`).

2. Gestion du personnel (CRUD)
- Lister, créer, afficher, mettre à jour et supprimer des enregistrements de `Personnel` (`PersonnelController`).
- Modèle `Personnel` : authentification (extends `Authenticatable`), relations vers `Enseigne` et `Programmation`.

3. Filières et niveaux
- CRUD pour `Filiere` et `Niveau` avec relations (une filière a plusieurs niveaux, un niveau a plusieurs UEs).
- Validation d'intégrité référentielle (ex. `code_filiere` existant lors de création de `Niveau`).

4. UE (Unités d'enseignement) et EC (Éléments constitutifs)
- CRUD d'`Ue` (lié à `Niveau`) et d'`Ec` (lié à `Ue`), gestion des heures et descriptifs.

5. Salles
- CRUD de `Salle` avec statut (`DISPONIBLE` / `NON DISPONIBLE`).
- Endpoints pour obtenir uniquement les salles disponibles ou non disponibles.
- Export / affichage PDF des salles via DomPDF (`downloadPdf`, `viewPdf`).

6. Programmation (planning)
- Création d'enregistrements de programmation liant `code_ec`, `num_salle`, `code_pers`, dates et heures, statut (`ProgrammationController::store`).
- Modèle `Programmation` : relations vers `Ec`, `Personnel` et `Salle`.
- Remarque : méthodes index/show/update/destroy à implémenter.

7. Enseignement / affectation
- `EnseigneController` présent mais non implémenté : prévu pour gérer l'affectation d'EC aux enseignants.

8. Routes & organisation API
- Observation : `routes/api.php` est vide dans le repo ; le frontend appelle des endpoints racine (ex. `/filieres`, `/niveaux`) — il faut vérifier `routes/web.php` et centraliser l'API sous `/api` si souhaité.

Endpoints observés (exemples)
- Auth : `POST /api/register`, `POST /api/login`, `POST /api/logout`
- Filières : `GET /filieres`, `POST /filieres`, `PUT /filieres/{code_filiere}`, `DELETE /filieres/{id}`
- Niveaux : `GET /niveaux`, `POST /niveaux`, `PUT /niveaux/{code_niveau}`, `DELETE /niveaux/{id}`
- UE / EC : endpoints RESTful gérés par `UeController` et `EcController`
- Salles : endpoints RESTful + `GET` pour salles disponibles / non disponibles + PDF
- Programmation : `POST /programmation` (création)

Observations techniques & points d'amélioration
- Corriger bugs critiques : ex. `UeController::update` utilise `$ues::update(...)` (devrait être `$ues->update(...)`).
- Implémenter méthodes manquantes : `ProgrammationController` (index/show/update/destroy), `EnseigneController` CRUD.
- Centraliser les routes API dans `routes/api.php` et protéger les routes avec `auth:sanctum`.
- Harmoniser les réponses JSON et les codes HTTP.
- Frontend : `AuthService.login` n'appelle pas le backend (implémentation locale) → intégrer l'auth via tokens et ajouter un interceptor HTTP.

Tâches et sous-tâches (suggestions prioritaires)

Priorité haute
- Stabiliser l'API : déclarer routes RESTful dans `routes/api.php` et appliquer `auth:sanctum` où nécessaire.
- Corriger bugs critiques (par ex. `UeController::update`).
- Implémenter CRUD complet pour `Programmation` et validations métier de base (conflits de salle/enseignant).

Priorité moyenne
- Implémenter `Enseigne` (affectation EC ↔︎ enseignant).
- Ajouter template Blade pour l'export PDF des salles (`resources/views/pdf/salles.blade.php`).
- Mettre à jour le frontend pour gérer correctement les tokens (login via API, stockage `access_token`, interceptor Authorization).

Priorité basse
- Tests PHPUnit & E2E, Postman collection, documentation OpenAPI (l5-swagger), CI/CD.

Livrables recommandés
- Postman collection minimaliste pour tester les endpoints CRUD.
- Branch `fix/backend-stabilization` avec corrections critiques.
- Suite de tests PHPUnit ciblés (auth, filières, niveaux, programmation).

Étapes suivantes proposées
- Générer un fichier Word/PDF si besoin (je peux convertir ce Markdown en `.docx`).
- Corriger immédiatement les bugs mineurs et créer une branche de correction.
- Générer une Postman collection minimaliste depuis les controllers.

---
Fichier créé automatiquement : `PROJECT_FEATURES.md`