# Contrat API REST à garder inchangé

Base locale : http://127.0.0.1:8000/api
Les routes suivantes sont celles de la version commune. Ne pas réutiliser les anciennes routes du prototype (`/api/profile`, `/api/notes`, `/api/communications`, `/api/register`).

| Méthode | Route | Données renvoyées |
|---|---|---|
| POST | /api/login | objet avec token, token_type, expires_in, parent |
| GET | /api/profil | objet parent ; pas de mot de passe |
| GET | /api/eleves | tableau d'élèves autorisés avec classe |
| GET | /api/eleves/{id} | objet élève avec classe |
| GET | /api/eleves/{id}/notes | objet avec notes (tableau), moyenne (nombre ou null) |
| GET | /api/eleves/{id}/absences | tableau d'absences |
| GET | /api/eleves/{id}/emploi-temps | tableau de séances avec matière et enseignant |
| GET | /api/annonces | tableau d'annonces des classes autorisées |
| GET | /api/enseignants | tableau d'enseignants autorisés |
| GET | /api/messages | tableau des messages du parent |
| POST | /api/messages | message créé (201) |
| POST | /api/logout | 204, sans corps |

Toutes sauf login exigent `Authorization: Bearer <token>`. Demander `Accept: application/json`. Pour POST avec corps JSON, utiliser `Content-Type: application/json`.

Login envoie `email` et `password` (pas `mot_de_passe`).

Création de message envoie `id_enseignant`, `sujet`, `contenu`. Le serveur détermine `id_parent`. Si le destinataire n'est pas autorisé, 403. Une ressource enfant hors périmètre renvoie 404 ; token absent/invalide 401 ; validation incorrecte 422.

Les listes sont des tableaux JSON directs et non des enveloppes `data`. Le résultat des notes est un objet spécifique. Après un logout 204, ne pas appeler response.json().

## JavaScript et Blade
Le parcours Blade existant utilise une session Web : n'y ajoutez pas un second login API obligatoire. Pour un client API séparé, appeler les endpoints avec Fetch et le token en mémoire (ne pas stocker les jetons dans le code ou le dépôt, ni dans localStorage pour les données scolaires). Utiliser textContent pour afficher des données reçues. L'API peut aussi être démontrée dans Postman.
