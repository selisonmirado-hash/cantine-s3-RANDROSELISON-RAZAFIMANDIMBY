# Journal de travail : ETU1057


- **Nom et prénom** : RAZAFIMANDIMBY Ny Fitiavanarimanana
- **Numéro d'étudiant** : ETU4885
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/selisonmirado-hash/cantine-s3-RANDROSELISON-RAZAFIMANDIMBY
- **Binôme** : RANDRO SELISON Mirado (ETU004667)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-21 13:40 | Clone du dépôt, `composer install`, `php bin/init-db.php`, page affichée | 3e7a1b0 | Page d'accueil affichée | Lecture du premier commit « Projet de départ » en ligne avec Tahina |
| 2026-12-21 14:09 | Relecture de T1 de Tahina (route de réservation) | 9c41f2d | N1-09, N1-17 | J'ai signalé `date('Y-m-d')` : la date du jour doit venir du formulaire. Corrigé par Tahina. |
| 2026-12-21 14:30 | T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour), fichier `src/Disponibilite.php` | 5fa09c3 | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21 | Relu par Tahina : elle a testé N1-22, qui a échoué |
| 2026-12-21 14:37 | Relecture de T2 de Tahina (R1 et R2) | b82d7e5 | N1-11 : `2026-02-30` accepté à tort | Remarque transmise à Tahina, corrigée en d1e84c6 |
| 2026-12-21 14:46 | T3 (correction) : les réservations annulées ne comptent plus dans R4 | 71d3e8a | N1-22, N1-18, N1-19 | Tahina a rejoué N1-18 à N1-24 : tous OK |
| 2026-12-21 14:48 | T4 : jeux d'essai de R1 et R2 sur le code de Tahina | e2c58a4 | N1-01 à N1-14 | Tout réussi après la correction de la date inexistante |
| 2026-12-21 15:20 | T5 : fonction de calcul du montant (R5, R6, R7), enregistrement, message | 18bf6d0 | N2-01, N2-02, N2-03, N2-04, N2-06, N2-07 | Relu par Tahina : l'arrondi était faux, voir ci-dessous |
| 2026-12-21 15:35 | T5 (correction) : arrondi à la centaine **supérieure** | a47c3e9 | N2-05, N2-08, N2-09 | Tahina a rejoué N2-01 à N2-09 : tous OK |
| 2026-12-21 15:50 | T7 : jeux d'essai de R8 sur le code de Tahina | 4b7e913 | N2-10 à N2-19 | N2-17 acceptait à tort une réservation déjà commencée : voir le journal de Tahina (0f2b6c8) |
| 2026-12-21 16:08 | T8 : réponses aux questions dans `NOTES.md`, vérification du dépôt en ligne | f09a7d6 | Les 43 cas | Dépôt vérifié en navigation privée avec Tahina |

## Difficultés rencontrées

- **Push refusé.** Tahina avait poussé avant moi : message « rejected ... fetch first ». Solution : `git pull`, puis `git push` (étape « push refusé » de `AIDE-GIT.md`).
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai compris l'ordre de calcul : base, majoration, remise, puis arrondi. Si on arrondit avant la remise, le montant final change. J'ai aussi compris que le travail en binôme sert surtout à tester le code de l'autre : mes erreurs, c'est Tahina qui les a trouvées.
