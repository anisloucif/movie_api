<?php
require 'header.php';
require 'fonctions.php';
?>

<div class="container">

<?php
if (isset($_GET['query']) && !empty(trim($_GET['query']))) {

    $query = htmlspecialchars(trim($_GET['query']));

    echo '<h4 class="mb-4"><i class="bi bi-film me-2"></i>'
       . 'Films trouvés pour : <span class="text-warning">' . $query . '</span></h4>';

    $films = searchFilms($query);

    if (empty($films)) {
        echo '<div class="alert alert-info">Aucun film trouvé pour "<strong>'
           . $query . '</strong>".</div>';
    } else {
        echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">';

        foreach ($films as $film) {
            $titre   = htmlspecialchars($film['title']        ?? 'Titre inconnu');
            $affiche = $film['poster_path']  ?? null;
            $resume  = htmlspecialchars($film['overview']     ?? '');
            $annee   = isset($film['release_date']) && strlen($film['release_date']) >= 4
                       ? substr($film['release_date'], 0, 4)
                       : '';
            ?>
            <div class="col">
              <div class="card h-100">
                <?php if ($affiche): ?>
                  <img src="<?= imgUrl($affiche, 'w342') ?>"
                       class="card-img-top"
                       alt="<?= $titre ?>">
                <?php else: ?>
                  <div class="img-placeholder">
                    <i class="bi bi-camera-video"></i>
                  </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column p-2">
                  <p class="fw-bold small mb-1"><?= $titre ?></p>
                  <?php if ($annee): ?>
                    <small class="text-muted mb-1"><?= $annee ?></small>
                  <?php endif; ?>
                  <?php if ($resume): ?>
                    <small class="text-muted" style="font-size:.7rem; line-height:1.3;">
                      <?= mb_substr($resume, 0, 80) ?>…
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
    echo '<div class="alert alert-secondary">'
       . '<i class="bi bi-info-circle me-2"></i>'
       . 'Utilisez la barre de recherche pour trouver un film.</div>';
}
?>

</div><!-- /.container -->

<?php require 'footer.php'; ?>
