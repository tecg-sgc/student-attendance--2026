# Examen SGC – janvier 2026

> Cet examen consiste à évaluer votre capacité à comprendre, adapter, étendre et utiliser une base de données existante avec PHP.

---

## Missions

### 1. Liez les assets

* Liez correctement :

  * la feuille de style CSS;
  * le script JavaScript, mais seulement quand on est sur la page `/presences`.(Le script doit-être chargé dans le head.)

---

### 2. Étendez la base de données

Étendez la base de données afin d’y intégrer la notion de **PAE (Programme Annuel de l’Étudiant)**, en respectant la structure existante. Chaque nouvelle table doit contenir (comme les autres tables) :

* une clé primaire `id`;
* les colonnes `created_at`, `updated_at`, `deleted_at` ;
* **les contraintes nécessaires à la cohérence des données**.

#### PAE

* Associez un PAE à un étudiant et à une année scolaire.
* Autorisez l’ajout de plusieurs **UE** au PAE d’un étudiant pour une année donnée mais empêcher la présence d’une même UE plus d’une fois dans le PAE d’un étudiant pour une même année.

#### Sessions d’examen

* Définissez une session d’examen par :

  * un **nom**, limité aux valeurs :

    * `Janvier`
    * `Juin`
    * `Septembre`
  * une **date de début** ;
  * une **date de fin**.
* Liez chaque session d’examen à **une année scolaire**.

#### Résultats

* Pour chaque **session d’examen**, associez à un étudiant un **résultat** pour chaque **AA** présentée.
* Ajoutez :

  * une **cote**, comprise entre **0 et 20** ;
  * une **réussite**, dont la valeur peut être :

    * `NULL` ;
    * `Caractère accidentel` ;
    * `Vote du jury`.
* Ajoutez une **note textuelle** facultative.

---

### 3. Gérez les migrations

Adaptez les scripts de migration afin de permettre :

* la **suppression** de la base de données via :

```bash
php db/migrations/down.php
```

* la **création** de la base de données via :

```bash
php db/migrations/up.php
```

---

### 4. Mettre à jour le seeder

Ajoutez une requête d’insertion dynamique qui :

* ajoute automatiquement au **PAE** :

  * de tous les étudiants appartenant à un groupe dont le code :

    * contient `TECG2` suivi d’un ou plusieurs caractères ;
    * puis contient `W20` ;
  * toutes les **UE de grade B2** de l’année scolaire en cours.

Ignorez les étudiants appartenant à d’autres groupes.

---

### 5. Implémentez les requêtes et les affichages

Implémentez les fonctions nécessaires pour retourner les données demandées, puis adaptez les vues `.php` existantes. Le code HTML est fourni, il s'agit donc là aussi d'un moyen de confronter vos résultats à ceux attendus.

⚠️ Soyez attentif aux pluriels lorsque vous générez votre code HTML, ceci fait partie de l'évaluation.


#### Page d’accueil

* Ajoutez la fonction `getStats` qui retourne les statistiques globales suivantes dans la page d'accueil :

| total_students | total_teachers | total_ues | total_aas | total_sessions_current_year | total_groups |
| -------------- | -------------- | --------- | --------- | --------------------------- | ------------ |
| ...            | ...            | ...       | ...       | ...                         | ...          |

---

#### Page professeurs

* Mettez à jour le routeur pour afficher la page des professeurs.
* Ajoutez la fonction `getAllTeachersInfo` qui retourne tous les professeurs. Notez qu'ils sont triés sur le `nom` et `prénom`.
* Si le numéro de téléphone d’un professeur n’est pas défini, utilisez celui présent dans la table `school_info`.
* Lorsque le professeur n'est pas responsable d'UE et qu'il le donne aucune AA alors affichez `Aucun rôle pédagogique renseigné`, dans le code HTML.

| id | first_name | last_name | email | phone | total_ues | total_aas |
| -- | ---------- | --------- | ----- | ----- | --------- | --------- |
| …  | …          | …         | …     | …     | …         | …         |

---

#### Page des présences

* Ajoutez une fonction `getInfoFromSession` permettant d’obtenir les informations générales d’une séance de cours à partir d’une date écrite en dur dans le code. Par exemple : `2025-12-05 08:30:00`.

| title | starts_at | ends_at | aas_title | ues_title | first_name | last_name | classrooms | group | total_students |
| ----- | --------- | ------- | --------- | --------- | ---------- | --------- | ---------- | ----- | -------------- |
| …     | …         | …       | …         | …         | …          | …         | …          | …     | …              |

---

#### Page étudiants

* Ajoutez la fonction `getStudentsByGroupsWithUECount`. (Ceci nécessite d'avoir fait la requête d'insertion de données, pour avoir le même résultat.)

Cette fonction doit :

* Trier les étudiants par **groupe** (ordre décroissant) , puis par **nom** et **prénom** (ordre croissant) ;
* afficher `sans-groupe` pour les étudiants sans groupe ;
* retourner `0` crédit pour les étudiants sans UE dans leur PAE.
* Notez que si l'étudiant n'a pas de programme à son PAE alors afficher `Pas d'UE à son PAE.` dans le code HTML.

| group | matricule | email | first_name | last_name | total_ues | total_credits |
| ----- | --------- | ----- | ---------- | --------- | --------- | ------------- |
| …     | …         | …     | …          | …         | …         | …             |

---



Bon Travail.
