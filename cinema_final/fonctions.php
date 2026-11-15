<?php
require_once 'get-proxy.php';


// Clé API TMDB : dans config.php (non versionné, voir README)
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    define('API_KEY', getenv('TMDB_API_KEY') ?: '');
}
define('IMG_BASE', 'https://image.tmdb.org/t/p/');
define('API_BASE', 'https://api.themoviedb.org/3');

/**
 * Retourne les 20 films les plus populaires.
 * Format retourné : tableau associatif PHP (clés : title, poster_path, id, overview…)
 */
function popularMovies(): array
{
    $url      = API_BASE . '/movie/popular?api_key=' . API_KEY . '&language=fr-FR';
    $response = getProxy($url);
    $data     = json_decode($response, true);
    return $data['results'] ?? [];
}

/**
 * Recherche des acteurs par mot-clé.
 * @param  string $query  Le mot-clé saisi par l'utilisateur
 * @return array          Tableau d'acteurs (name, profile_path, id…)
 */
function searchActeurs(string $query): array
{
    $url      = API_BASE . '/search/person?api_key=' . API_KEY . '&query=' . urlencode($query);
    $response = getProxy($url);
    $data     = json_decode($response, true);
    return $data['results'] ?? [];
}

/**
 * Recherche des films par mot-clé.
 * @param  string $query  Le mot-clé saisi par l'utilisateur
 * @return array          Tableau de films (title, poster_path, id, overview…)
 */
function searchFilms(string $query): array
{
    $url      = API_BASE . '/search/movie?api_key=' . API_KEY . '&language=fr-FR&query=' . urlencode($query);
    $response = getProxy($url);
    $data     = json_decode($response, true);
    return $data['results'] ?? [];
}

/**
 * Retourne la filmographie (films) d'un acteur.
 * @param  int   $personId  L'identifiant TMDB de l'acteur
 * @return array            Tableau de films triés par popularité décroissante
 */
function filmsParActeur(int $personId): array
{
    $url      = API_BASE . '/person/' . $personId . '/movie_credits?api_key=' . API_KEY . '&language=fr-FR';
    $response = getProxy($url);
    $data     = json_decode($response, true);
    $films    = $data['cast'] ?? [];


    usort($films, fn($a, $b) => ($b['popularity'] ?? 0) <=> ($a['popularity'] ?? 0));

    return array_slice($films, 0, 20); 
}

/**
 * Retourne l'URL complète d'une image TMDB.
 * @param  string|null $path  Le chemin retourné par l'API (ex: /abc123.jpg)
 * @param  string      $size  La taille souhaitée (w185, w342, w500, w780…)
 * @return string             L'URL complète, ou une image placeholder si pas de photo
 */
function imgUrl(?string $path, string $size = 'w342'): string
{
    if (empty($path)) {
        return 'images/movie1.png';
    }
    return IMG_BASE . $size . $path;
}
?>
