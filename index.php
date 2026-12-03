<?php

declare(strict_types= 1);

session_start();

require_once('src/Core/ControllerInterface');

require_once('src/View/partial/_head.php');
require_once('src/View/partial/_header.php');



require_once 'src/Controller/CategoryCtrl.php';
require_once 'src/Controller/MovieCtrl.php';
require_once 'src/Controller/UserCtrl.php';
require_once 'src/Core/Database.php';
require_once 'src/Core/Model.php';
require_once 'src/Model/CategoryModel.php';
require_once 'src/Model/MovieModel.php';
require_once 'src/Model/UserModel.php';

require_once 'src/Service/OmdbService.php';



$page = filter_input(INPUT_GET,'page');

$route = [
  "movie"     => MovieCtrl::class,
  "category"  => CategoryCtrl::class,
  "user"      => UserCtrl::class,
];

$controller = null;

foreach ($route as $routeValue => $className) {  

  if($page === $routeValue) {

    $controller = new $className();
    $controller->manage();
    break;
  }
}

if($controller === null) {
  $controller = new MovieCtrl();
  $controller->manage();
}


require_once('src/View/partial/_footer.php');
?>