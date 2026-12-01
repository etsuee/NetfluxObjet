<?php 
declare(strict_types= 1);


class MovieCtrl {

  private array $omdbGenres = [
    'Action'      => 'Action',
    'Adventure'   => 'Adventure',
    'Comedy'      => 'Comedie',
    'Drama'       => 'Drame',
    'Horror'      => 'Horreur',
    'Romance'     => 'Romance',
    'Sci-Fi'      => 'SF',
    'Thriller'    => 'Thriller',
    'Western'     => 'Western',
    'Fantasy'     => 'Fantastique',
  ];

  private string|null $msgError  = null;
  private string|null $msgSuccess = null;
  private MovieModel $movieModel;
  private array $movies = [];

  private string $search = "";

  private OmdbService $omdbService;

  private array $searchResult = [];

  private CategoryModel $categoryModel;

  private array $categories = [];

  public function __construct() {

    $this->movieModel = new MovieModel(); 
  }

  public function manage(): void {

    if (!isset($_SESSION['user'])) {

      header('Location: indes.php?page=user&action=signin');
      exit();
    }

    $action = filter_input(INPUT_GET,"action");

    if ($action === "listmovies") {

      $this->listMovies();

    } elseif ($action === 'addMovie') {
      $this->showAddMovie();
    }
  }

  private function showAddMovie(): void {

    $this->omdbService = new OmdbService();
    $this->categoryModel = new CategoryModel();

    $categories = $this->categoryModel->getAll();

    if ($categories === null ) { 

      $this->msgError = "Impossible de recuperer les categories";

      $this->categories = [];
    } else {

      $this->categories = $categories;
    }

    $imdbId = filter_input(INPUT_POST,"imdbID");
   
    if (is_string($imdbId)) {

      $this->addMovieFromOmdb(trim($imdbId));
    }

    $this->searchOmdb();

    require_once 'src/View/addMovie.php';
  }

  private function addMovieFromOmdb(string $imdbId): void {  

    $movie = $this->omdbService->getMovie($imdbId);
    var_dump($movie);

    if ($movie === null) {

      $this->msgError = "Ce film est introuvable sur OMdb";
      return;
    }

    $this->findCategory($movie['genres']);
  }

  private function findCategory(array $genres): array|null {

    foreach ($genres as $genre) {

      $categoryName = $this->omdbGenres[$genre] ?? null;

      foreach ($this->categories as $category) {

        if ($category['categoryName'] === $categoryName) {

          return $category;
        }
      }
    }

    return null;
  }

  private function searchOmdb(): void {

    $search = filter_input(INPUT_GET,'search');
    $this->search = is_string($search) ? trim($search) :'';

    if ($this->search === '') {

      return;
    }

   
    $this->searchResult = $this->omdbService->search($this->search);

    if (empty($this->searchResult)) {

      $this->msgError = "Aucun film trouvé pour $this->search";
    }
  }

  private function listMovies(): void {
    
    $movies = $this->movieModel->getAll(); 

    if ($movies === null) {

      $this->msgError = "Impossible de charger la liste des films";

    } elseif ($movies === false) {

      $this->msgError = "Aucun film trouvé";

    } else {

      $this->movies = $movies;
      $nbMovies = count($movies);

      $this ->msgSuccess = "Il y a $nbMovies film" . ($nbMovies > 1 ? "s": "");
    }

    require_once 'src/View/list.php';
  }
}