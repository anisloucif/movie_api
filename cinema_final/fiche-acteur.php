<?php
require 'header.php';
require 'fonctions.php';
?>

<div class="container">

<?php

if (isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id'])) {

    $personId = (int)$_GET['id'];

  
    $infoUrl  = API_BASE . '/person/' . $personId . '?api_key=' . API_KEY . '&language=fr-FR';
    $infoRaw  = getProxy($infoUrl);
    $info     = json_decode($infoRaw, true);

    $nomActeur = htmlspecialchars($info['name'] ?? 'Acteur inconnu');
    $photoPath = $info['profile_path'] ?? null;
    $bio       = htmlspecialchars($info['biography'] ?? '');
    ?>

  
    <div class="row mb-4">
      <div class="col-md-3 text-center">
        <?php if ($photoPath): ?>
          <img src="<?= imgUrl($photoPath, 'w342') ?>"
               class="img-fluid rounded shadow"
               alt="<?= $nomActeur ?>"
               style="max-height:350px; object-fit:cover;">
        <?php else: ?>
          <div class="img-placeholder rounded" style="height:280px;">
            <i class="bi bi-person-fill"></i>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-md-9">
        <h3 class="mb-2"><?= $nomActeur ?></h3>
        <?php if (!empty($info['birthday'])): ?>
          <p class="text-muted mb-1">
            <i class="bi bi-calendar3 me-1"></i>
            Né(e) le <?= htmlspecialchars($info['birthday']) ?>
            <?php if (!empty($info['place_of_birth'])): ?>
              à <?= htmlspecialchars($info['place_of_birth']) ?>
            <?php endif; ?>
          </p>
        <?php endif; ?>
        <?php if ($bio): ?>
          <p class="mt-3" style="font-size:.9rem;">
            <?= mb_substr($bio, 0, 500) ?>
            <?= mb_strlen($bio) > 500 ? '…' : '' ?>
          </p>
        <?php endif; ?>
      </div>
    </div>

    <hr>

    <h5 class="mb-3">
      <i class="bi bi-camera-reels me-2 text-warning"></i>Filmographie
    </h5>

    <?php
    
    $films = filmsParActeur($personId);

    if (empty($films)) {
        echo '<div class="alert alert-info">Aucun film trouvé pour cet acteur.</div>';
    } else {
        echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">';
        foreach ($films as $film) {
            $titre   = htmlspecialchars($film['title']   ?? 'Titre inconnu');
            $affiche = $film['poster_path'] ?? null;
            $annee   = isset($film['release_date']) && strlen($film['release_date']) >= 4
                       ? substr($film['release_date'], 0, 4) : '';
            $role    = htmlspecialchars($film['character'] ?? '');
            ?>
            <div class="col">
              <div class="card h-100">
                <?php if ($affiche): ?>
                  <img src="<?= imgUrl($affiche, 'w342') ?>"
                       class="card-img-top"
                       alt="<?= $titre ?>">
                <?php else: ?>
                  <div class="img-placeholder"><i class="bi bi-camera-video"></i></div>
                <?php endif; ?>
                <div class="card-body p-2 d-flex flex-column">
                  <p class="fw-bold small mb-1"><?= $titre ?></p>
                  <?php if ($annee): ?>
                    <small class="text-muted"><?= $annee ?></small>
                  <?php endif; ?>
                  <?php if ($role): ?>
                    <small class="text-muted fst-italic" style="font-size:.7rem;">
                      Rôle : <?= $role ?>
                    </small>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php
        }
        echo '</div>'; // .row
    }

} else {
    echo '<div class="alert alert-warning">'
       . '<i class="bi bi-exclamation-triangle me-2"></i>'
       . 'Aucun acteur sélectionné. '
       . '<a href="popular.php" class="alert-link">Retour à l\'accueil</a>.</div>';
}
?>

</div><!-- /.container -->

<?php require 'footer.php'; ?>
