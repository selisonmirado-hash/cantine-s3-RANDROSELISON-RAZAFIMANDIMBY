# Journal IA : ETU4885

- **Nom et prénom** : RAZAFIMANDIMBY Ny Fitiavanarimanana
- **Numéro d'étudiant** : ETU4885

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-21 14:18 | Claude | Explique `SUM` et `COALESCE` en SQLite avec un exemple | **Gardée.** Explication claire. J'ai écrit moi-même la requête sur ma table `reservations`. | Essai de la requête dans le navigateur avec le cas N1-19 : le jour du 2026-03-11 donne 110 couverts | 5fa09c3 |
| 2 | 2026-12-21 14:44 | Claude | Que signifient les lignes `<<<<<<<` et `=======` dans un fichier après `git pull` ? | **Gardée.** Explication du contenu de chaque côté du conflit. J'ai résolu le conflit moi-même avec Tahina dans `public/index.php`. | Page rechargée après la résolution : formulaire et liste visibles | 71d3e8a |
| 3 | 2026-12-21 15:22 | ChatGPT | Écris le calcul de 10 % et l'arrondi à la centaine supérieure en PHP, avec des entiers | **Modifiée.** La réponse utilisait `intdiv($montant, 100) * 100`, qui arrondit vers le **bas** (4 950 devient 4 900). J'ai changé en `intdiv($montant + 99, 100) * 100`. La partie sur le pourcentage avec `intdiv` est restée. | N2-05 : montant attendu 5 000 Ar. Avant : 4 900 Ar. Après : 5 000 Ar. N2-08 et N2-09 aussi corrects. | a47c3e9 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'arrondi (n° 3). L'IA a donné un arrondi vers le bas. Le cas N2-05, avec sa valeur de 5 000 Ar, l'a montré tout de suite.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la boucle de R4. Pour chaque jour de la période, j'additionne les couverts des réservations confirmées qui contiennent ce jour, puis je compare à 120.
