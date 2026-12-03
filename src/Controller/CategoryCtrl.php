<?php
declare(strict_types=1);

class CategoryCtrl implements ControllerInterface {

  public function manage(): void {

    if (!isset($_SESSION['user'])) {

      header('Location: index.php?page=user&action=signin');
      exit();
    }

    $action = filter_input(INPUT_GET,"action");

    if ($action === "moviecategory") {

      $this->listCategories();
    } 
  }

  private function listCategories(): void {

  }
}