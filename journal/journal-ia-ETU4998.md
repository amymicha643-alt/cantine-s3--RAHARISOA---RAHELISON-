# Journal IA : ETU<4998>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAHARISOA
- **Numéro d'étudiant** : ETU4998

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Aide Git : erreur au push, jeton d'accès, dépôt créé au mauvais endroit | Gardée : `git init` refait dans le projet, jeton utilisé | `git remote -v`, puis fichiers vus à la racine du dépôt sur GitHub | <hash> |
| 2 | 2026-12-18 | Claude | Code de `src/Validation.php` (R1, R2) et de la route `POST /reserver` | Gardée, `render` complété avec les clés de la route `GET /` | Tests N1-01 à N1-14 dans le navigateur | <hash> |
| 3 | 2026-12-18 | Claude | Réponses aux questions de réflexion et aide pour les journaux | Modifiée : reformulées avec mes mots | Relues, je sais les expliquer | <hash> |

## Bilan personnel

- Réponse de l'IA incomplète : le `render` de la route POST était vide. Je l'ai vu en lisant le code. Je l'ai complété avec les clés de la route `GET /`.
- Ce que je sais expliquer seule : `dateValide` refuse le 2026-02-30. Elle reformate la date et la compare au texte saisi.

