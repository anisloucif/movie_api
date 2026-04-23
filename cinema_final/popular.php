<?php
require 'header.php';
require 'fonctions.php';

$films = popularMovies();
?>

<div class="container">
  <h4 class="mb-4">
    <i class="bi bi-fire text-danger me-2"></i>Films les plus populaires
  </h4>

  <?php if (empty($films)): ?>
    <div class="alert alert-warning">
      Impossible de charger les films. Vérifiez votre connexion Internet.
    </div>
  <?php else: ?>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">
      <?php foreach ($films as $film): ?>
        <div class="col">
          <div class="card h-100">
            <?php if (!empty($film['poster_path'])): ?>
              <img src="<?= imgUrl($film['poster_path'], 'w342') ?>"
                   class="card-img-top"
                   alt="<?= htmlspecialchars($film['title']) ?>">
            <?php else: ?>
              <div class="img-placeholder"><i class="bi bi-film"></i></div>
            <?php endif; ?>
            <div class="card-body d-flex flex-column p-2">
              <p class="card-title fw-bold small mb-1">
                <?= htmlspecialchars($film['title']) ?>
              </p>
              <?php if (!empty($film['release_date'])): ?>
                <small class="text-muted"><?= substr($film['release_date'], 0, 4) ?></small>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
