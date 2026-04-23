# Compte rendu – Projet API Movie DB
 
Anis LOUCIF


---

## 1. Rôle des attributs du formulaire HTML

Le projet utilise deux formulaires de recherche dans `header.php`.

### Attribut `action`
Indique **vers quelle page les données sont envoyées** lors de la soumission du formulaire.  
Exemple : `action="search-acteurs.php"` → les données sont envoyées vers `search-acteurs.php`.

### Attribut `method`
Définit **la façon dont les données transitent** entre le navigateur et le serveur.  
Deux valeurs sont possibles : `get` (dans l'URL) ou `post` (dans le corps de la requête).

### Attribut `name`
Donne **un nom à chaque champ de saisie**. C'est ce nom qui permet de récupérer la valeur en PHP.  
Exemple : `name="query"` → accessible en PHP via `$_GET['query']` ou `$_POST['query']`.

---

## 2. Différence entre GET et POST

| Critère | GET | POST |
|--------|-----|------|
| Données visibles dans l'URL | ✅ Oui (`?query=tom`) | ❌ Non |
| Limite de taille | ~2 000 caractères | Illimitée |
| Mise en favoris / partage de l'URL | ✅ Possible | ❌ Impossible |
| Sécurité | Faible (données visibles) | Meilleure |
| Usage typique | Recherches, filtres | Connexion, envoi de données sensibles |

**Choix retenu dans ce projet :** `GET`, car c'est une fonction de recherche. L'URL résultante (`search-acteurs.php?query=tom`) peut être copiée ou partagée.

---

## 3. Fichiers du projet et rôle de chacun

| Fichier | Rôle |
|--------|------|
| `get-proxy.php` | Effectue les requêtes HTTP vers l'API TMDB (fonctionne au lycée avec proxy ET à la maison sans proxy) |
| `fonctions.php` | Contient toutes les fonctions qui appellent l'API |
| `header.php` | Barre de navigation + formulaires de recherche (inclus sur toutes les pages) |
| `footer.php` | Pied de page Bootstrap (inclus sur toutes les pages) |
| `popular.php` | Page d'accueil : films les plus populaires |
| `search-films.php` | Page de résultats de la recherche de films |
| `search-acteurs.php` | Page de résultats de la recherche d'acteurs |
| `fiche-acteur.php` | Fiche détaillée d'un acteur + sa filmographie *(point 6)* |

---

## 4. Fonctions créées dans `fonctions.php`

### `popularMovies() : array`
Retourne les 20 films les plus populaires.  
**Endpoint :** `GET /movie/popular`  
**Format retourné :** tableau de films, chaque film contenant `title`, `poster_path`, `id`, `release_date`, `overview`…

### `searchActeurs(string $query) : array`
Recherche des acteurs par mot-clé.  
**Endpoint :** `GET /search/person?query=…`  
**Format retourné :** tableau d'acteurs avec `id`, `name`, `profile_path`, `known_for`…

### `searchFilms(string $query) : array`
Recherche des films par mot-clé.  
**Endpoint :** `GET /search/movie?query=…`  
**Format retourné :** tableau de films avec `id`, `title`, `poster_path`, `overview`, `release_date`…

### `filmsParActeur(int $personId) : array` *(point 6)*
Retourne la filmographie complète d'un acteur, triée par popularité décroissante.  
**Endpoint :** `GET /person/{id}/movie_credits`  
**Format retourné :** tableau de films avec `title`, `poster_path`, `release_date`, `character` (rôle joué)…

### `imgUrl(?string $path, string $size) : string`
Construit l'URL complète d'une image TMDB à partir du chemin retourné par l'API.  
Exemple : `/abc.jpg` + `w342` → `https://image.tmdb.org/t/p/w342/abc.jpg`

---

## 5. Vérifications PHP dans les pages de résultats

Avant tout appel à l'API, on vérifie que la saisie est valide :

```php
if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $query = htmlspecialchars(trim($_GET['query']));
    $resultats = searchActeurs($query); // ou searchFilms()
    // ... affichage
}
```

- `isset()` : vérifie que la clé `query` **existe** dans `$_GET`
- `empty()` : vérifie que le champ **n'est pas vide**
- `htmlspecialchars()` : sécurise la valeur pour éviter les injections HTML

---

## 6. Affichage des résultats

Les résultats sont affichés avec Bootstrap 5 sous forme de **grille de cartes** responsive.  
Chaque carte contient :
- La **photo** de l'acteur (ou l'**affiche** du film)
- Le **nom** / **titre**
- Un bouton vers la **fiche acteur** (pour les acteurs)

---

## 7. Utilisation bonus de l'API – Fiche Acteur (`fiche-acteur.php`)

**Objectif :** Depuis la liste des acteurs, cliquer sur un acteur affiche sa fiche complète avec sa filmographie.

**Flux :**
```
search-acteurs.php?query=tom
  → Clic sur "Filmographie"
    → fiche-acteur.php?id=500
      → filmsParActeur(500)
        → /person/500/movie_credits (API TMDB)
          → Affichage des 20 films les plus populaires
```

**Données affichées sur la fiche :**
- Photo, nom, date et lieu de naissance, biographie
- Grille des films : affiche, titre, année, rôle joué

---

## 8. Schéma du flux complet

```
[Utilisateur saisit "batman"]
        │
        ▼  method=GET
[search-films.php?query=batman]
        │
        ├─ isset($_GET['query']) ✓
        ├─ !empty(trim(...))    ✓
        │
        ▼
[searchFilms("batman")]
        │
        ▼
[getProxy(url API TMDB)]
        │
        ▼
[json_decode → tableau PHP]
        │
        ▼
[foreach → cartes Bootstrap]
        │
        ▼
[Affichage grille de films]
```
