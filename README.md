# Cinéma

Application web en PHP qui interroge l'API REST de The Movie Database (TMDB) : films populaires, recherche de films, recherche d'acteurs et fiche acteur avec sa filmographie.
Projet de 1re année de BTS SIO option SLAM (Lycée Léonard de Vinci, Melun), avril 2026.

**Technologies :** PHP 8, API REST (JSON), Bootstrap 5.

## Fichiers

| Fichier | Rôle |
| --- | --- |
| `popular.php` | Films populaires |
| `search-films.php` | Recherche de films |
| `search-acteurs.php` | Recherche d'acteurs |
| `fiche-acteur.php` | Fiche d'un acteur et ses films |
| `fonctions.php` | Appels à l'API TMDB |
| `get-proxy.php` | Appel HTTP : connexion directe, puis via le proxy du lycée si besoin |
| `ref/compte-rendu.md` | Compte rendu du projet |

Les données affichées sont échappées avec `htmlspecialchars` pour éviter l'injection de code.

## Lancer en local

1. Copier `cinema_final/config.example.php` en `cinema_final/config.php` et y mettre sa clé API TMDB.
2. Lancer `php -S localhost:8000 -t cinema_final`, puis ouvrir http://localhost:8000/popular.php
