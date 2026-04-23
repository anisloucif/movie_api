<?php
require 'header.php';
require 'fonctions.php';
?>

<div class="container">

<?php
if (isset($_GET['query']) && !empty(trim($_GET['query']))) {

    $query = htmlspecialchars(trim($_GET['query']));

    echo '<h4 class="mb-4"><i class="bi bi-person-search me-2"></i>'
       . 'Acteurs trouvés pour : <span class="text-warning">' . $query . '</span></h4>';

    $acteurs = searchActeurs($query);

    if (empty($acteurs)) {
        echo '<div class="alert alert-info">Aucun acteur trouvé pour "<strong>'
           . $query . '</strong>".</div>';
    } else {
        echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">';

        foreach ($acteurs as $acteur) {
            $nom   = htmlspecialchars($acteur['name'] ?? 'Inconnu');
            $photo = $acteur['profile_path'] ?? null;
            $id    = (int)($acteur['id'] ?? 0);
            ?>
            <div class="col">
              <div class="card h-100">
                <?php if ($photo): ?>
                  <img src="<?= imgUrl($photo, 'w185') ?>"
                       class="card-img-top"
                       alt="<?= $nom ?>">
                <?php else: ?>
                  <div class="img-placeholder">
                    <i class="bi bi-person-fill"></i>
                  </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column p-2">
                  <p class="fw-bold small mb-auto"><?= $nom ?></p>
                  <?php if ($id > 0): ?>
                    <a href="fiche-acteur.php?id=<?= $id ?>"
                       class="btn btn-outline-warning btn-sm mt-2">
                      <i class="bi bi-camera-reels me-1"></i>Filmographie
                    </a>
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
       . 'Utilisez la barre de recherche pour trouver un acteur.</div>';
}
?>

</div><!-- /.container -->

<?php require 'footer.php'; ?>
