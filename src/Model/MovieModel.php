<?php
declare(strict_types= 1);

class MovieModel extends Model {

  private array $movies = [];

  protected string $table = 'movie';

  public function addMovie(string $title, string $summary, int $year, int|null $minutes, string|null $picture, int|null $category): bool {

    try {
  
      $request = $this->pdo->prepare('INSERT INTO movie (movie_title, movie_summary, movie_year, movie_time, movie_picture, id_category) VALUES (?, ?, ?, ?, ?, ?)');

      return $request->execute([$title, $summary, $year, $minutes, $picture, $category]);
    } catch (Exception $e) {

      var_dump($e->getMessage());
      return false;
    }
  } 

  public function getMovieById(int $id) : array|false|null{

    try {

      $request = $this->pdo->prepare('SELECT movie.*,category.category_name 
      FROM category 
      RIGHT JOIN movie ON category.category_id = movie.id_category 
      WHERE movie_id = ?');

      $request->execute([$id]);

      return $request->fetch();

    } catch (PDOException $e) {

      return null;
    }
  }

}