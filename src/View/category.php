<?php 
require_once('src/View/partial/_head.php');
require_once('src/View/partial/_header.php');
require_once('src/View/partial/_alert.php');
?>

<main class="container">
  <h1>Gestion des catégories</h1>

  <!-- Formulaire ajout / modification -->
  <form action="" method="post">
    <label for="name">Nom</label>
    <input type="text" name="name" id="name" class="form-control"
           value="<?= $editCategory ? htmlspecialchars($editCategory['category_name']) : '' ?>" required>

    <button type="submit" name="<?= $editCategory ? 'update' : 'add' ?>" class="btn btn-primary">
      <?= $editCategory ? 'Enregistrer les modifications' : 'Ajouter' ?>
    </button>

    <?php if ($editCategory) { ?>
      <a href="category.php">Annuler</a>
    <?php } ?>
  </form>

  <!-- Liste -->
  <table class="table">
    <thead>
      <tr><th>Nom</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category) { ?>
        <tr>
          <td><?= htmlspecialchars($category['category_name']) ?></td>
          <td><?= $category['category_is_archived'] === 1 ? 'Archivée' : 'Active' ?></td>
          <td>
            <a href="category.php?edit=<?= (int) $category['category_id'] ?>">Modifier</a>

            <?php if ($category['category_is_archived'] === 0) { ?>
              <form action="" method="post" style="display:inline">
                <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                <button type="submit" name="archive">Archiver</button>
              </form>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</main>




<?php 
require_once('src/View/partial/_footer.php');
?>