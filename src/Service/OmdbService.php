<?php

class OmdbService {

  private string $apikey;

  public function __construct() {

    $this->apikey = "b90c39f8";
  }

  public function search(string $title): array {

    $url = "http://www.omdbapi.com/?apikey=" . $this->apikey ."&type=movie&s=" . urlencode($title);

    $json = file_get_contents($url);

    if ($json === false) {

      return [];
    }

    $data = json_decode($json, true);
   

    if (!is_array($data) || ($data['Response'] ?? 'False') === 'False' ) {

      return [];
    } 

    return $data['Search'];
  }

  public function getMovie(string $id): array|null {

    $url = "http://www.omdbapi.com/?apikey=" . $this->apikey . '&i='. $id;

    $json = file_get_contents($url);

    if ($json === false) {

      return null;
    }

    $data = json_decode($json, true);

     if (!is_array($data) || ($data['Response'] ?? 'False') === 'False' ) {

      return null;
    } 

    $minutes = (int) $data['Runtime'];

    return [
      'title' => $data['Title'],
      'summary' => $data['Plot'],
      'year' => (int) $data['Year'],
      'time' => $minutes > 0 ? $minutes : null,
      'genre' => explode(',', $data['Genre']),
      'picture' => $data['Poster'] !== 'N/A' ? $data['Poster'] : null,
    ];
  }
}
  