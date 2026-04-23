<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CinéDB – Films & Acteurs</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
  
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body { background-color: #f8f9fa; }

    
    .card { transition: transform .2s; }
    .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,.15); }
    .card-img-top {
      height: 280px;
      object-fit: cover;
    }

    
    .img-placeholder {
      height: 280px;
      background: #dee2e6;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #6c757d;
      font-size: 3rem;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark bg-dark sticky-top shadow">
  <div class="container">

    
    <a href="popular.php" class="navbar-brand d-flex align-items-center gap-2">
      <i class="bi bi-film fs-5"></i>
      <strong>CinéDB</strong>
    </a>

    
    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="popular.php">
            <i class="bi bi-fire me-1"></i>Top Films
          </a>
        </li>
      </ul>

      <!-- ===== Formulaire recherche Films =====
           action    : la page qui recevra les données (search-films.php)
           method    : "get" → les données passent dans l'URL (?query=…)
           name      : le nom du paramètre récupéré en PHP via $_GET['query']
      -->
      <form action="search-films.php" method="get" class="d-flex me-2">
        <div class="input-group input-group-sm">
          <input type="text"
                 name="query"
                 class="form-control rounded-pill-start"
                 placeholder="Rechercher un film…"
                 style="border-radius: 20px 0 0 20px;"
                 required>
          <button class="btn btn-warning" type="submit"
                  style="border-radius: 0 20px 20px 0;">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>

      <!-- ===== Formulaire recherche Acteurs =====
           Même principe que ci-dessus, redirige vers search-acteurs.php
      -->
      <form action="search-acteurs.php" method="get" class="d-flex">
        <div class="input-group input-group-sm">
          <input type="text"
                 name="query"
                 class="form-control"
                 placeholder="Rechercher un acteur…"
                 style="border-radius: 20px 0 0 20px;"
                 required>
          <button class="btn btn-info text-white" type="submit"
                  style="border-radius: 0 20px 20px 0;">
            <i class="bi bi-person-search"></i>
          </button>
        </div>
      </form>

    </div><!-- /.navbar-collapse -->
  </div><!-- /.container -->
</nav>

<main class="py-4">
