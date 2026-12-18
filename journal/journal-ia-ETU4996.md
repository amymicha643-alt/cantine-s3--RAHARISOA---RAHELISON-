# Journal IA : ETU4996

- **Nom et prénom** : RAHELISON Nambinintsoa Nicolas
- **Numéro d'étudiant** : ETU4996

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 15:15| Claude | Aide à comprendre le sujet et ce que A a fait (R1, R2, route) | Gardée : explications utiles pour situer mon travail | Lu moi-même le code de A | |
| 2 | 2026-12-18 15:15| Claude | Code de R3 et R4 et endroit où le placer | Gardée, adaptée au code de A (réutilise `dateValide`) | Tests N1-15 à N1-24 dans le navigateur | <hash T3> |
| 3 | 2026-12-18 | Claude | Aide pour la modification de `public/index.php` (appel du calcul du montant, enregistrement, message de succès) | Gardée, adaptée à mon code | Tests N2-01 à N2-09 dans le navigateur | <hash T5> |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée incomplète, et comment je l'ai vu : j'ai eu du mal à comprendre `controlerR3` et le `SELECT COALESCE`. Je les ai compris en les testant sur les cas N1-15 à N1-24.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R4 se vérifie jour par jour, et `statut = 'confirmee'` exclut les réservations annulées.