# Journal de travail : ETU4996

- **Nom et prénom** : RAHELISON Nambinintsoa Nicolas
- **Numéro d'étudiant** : ETU4996
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/amymicha643-alt/cantine-s3--RAHARISOA---RAHELISON-
- **Binôme** : RAHARISOA Amy (ETU4998)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 15:42 | Lecture du code de A (T1, T2) et recherche de l'endroit où écrire mon travail |a4c2783| | B a relu A|
| 2026-12-18 15:42| T3 : délai R3 et disponibilité R4 (`src/Disponibilite.php`, appel dans `public/index.php`) |a4c2783| N1-15 à N1-24 | A |
| 2026-12-18 16:05| T5 : calcul du montant R5, R6, R7 (`src/Calcul.php`, appel dans `public/index.php`) |8e21853| N2-01 à N2-09 | A : relir index.php |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 en croisé (je teste R8 de A) et réponses aux questions dans `NOTES.md` |382cace | N2-10 à N2-19 | B a relu A : test avec les donnees |
| 2026-12-18 | T8 : journaux finaux, étiquette `niveau-2`, vérification du dépôt en ligne |f7e1bd7| test reussis | A : teste code |
## Difficultés rencontrées

- **Fonction `controlerR3`.** Elle m'a posé des difficultés : il fallait calculer l'écart en jours entre la date du jour et le premier jour de la réservation. Solution : comprendre le calcul de l'écart avec `diff`, puis le tester sur N1-15 à N1-17.
- **Accès à la base avec `SELECT COALESCE`.** Cause : je ne comprenais pas comment faire la somme des couverts d'un jour sans résultat. Solution : `COALESCE(SUM(couverts), 0)` renvoie 0 quand aucune réservation ne correspond.

- **Modification de `public/index.php`.** Il fallait calculer le nombre de jours et l'écart avant d'appeler le calcul, puis enregistrer le montant dans le `INSERT` à la place de 0. Solution : calculer ces valeurs avec `diff` avant l'enregistrement, puis tester sur N2-01 à N2-09.

## Apprentissages

J'ai compris que R4 se vérifie jour par jour, et que `statut = 'confirmee'` exclut les réservations annulées. 