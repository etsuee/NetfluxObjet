<?php 
require_once('src/View/partial/_head.php');
require_once('src/View/partial/_header.php');
require_once('src/View/partial/_alert.php');
?>

<main class="container">

  <?php if ($this->movie) { ?>

    <h1><?= htmlspecialchars($this->movie['movie_title']) ?></h1>

    <div>

      <?php if($movie['movie_picture'] != null) { ?>
        <img src="<?= htmlspecialchars($this->movie["movie_picture"]) ?>" alt="">
      <?php } ?>

      <p>Titre : <?= htmlspecialchars($this->movie['movie_title']) ?></p>
      <p>Année : <?= htmlspecialchars($this->movie['movie_year']) ?></p>  
      <p>Durée : <?= htmlspecialchars($this->movie['movie_time']) ?></p>  

      <?php 
      if (isset($this->movie['category_name']) && !empty($this->movie['category_name'])) { ?>
        <p>Catégorie : <?= htmlspecialchars($this->movie['category_name']) ?></p>
      <?php } ?>
      <p>Résumé : <?= htmlspecialchars($this->movie['movie_summary']) ?></p>
    
    </div>

  <?php } ?>

</main>

<?php 
require_once('src/View/partial/_footer.php');
?>