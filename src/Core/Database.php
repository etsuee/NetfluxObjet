<?php 
declare(strict_types=1);

class Database {

  private static PDO|null $pdo = null;

  public static function getConnexion(): PDO {

    if (self::$pdo === null) {

      try {

        self::$pdo = new PDO('mysql:host=localhost; dbname=netflux', 'root', '',
        [

          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);    

      } catch (Exception $e) {

        die('Echec connecion BD D ' . $e->getMessage());

      }

    }

    return self::$pdo;
  }
}