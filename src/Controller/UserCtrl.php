<?php
declare(strict_types= 1);

class UserCtrl implements ControllerInterface  {

  private string|null $msgError  = null;
  private string|null $msgSuccess = null;
  private UserModel $userModel;

  public function __construct() {

      $this->userModel = new UserModel();  

  }

  public function manage(): void {

    $action = filter_input(INPUT_GET,"action");

    if ($action === 'signin') {

      $this->showSignIn();

    } elseif ($action === 'signup') {

      $this->showSignUp();

    } elseif ($action === 'selectuser') {

      $this->signIn();
      
    } elseif ($action === 'adduser') {

      $this->signUp();

    } elseif ($action === 'logout') {

      $this->logOut();
      
    } else {

      header('Location: index.php');
    }
  }

  private function showSignIn(): void { 

    require_once 'src/View/signin.php';
  }

  private function showSignUp(): void {

    require_once 'src/View/signup.php';
  }

  private function signUp(): void { 

    $pseudo = filter_input(INPUT_POST,'pseudo');
    $email = filter_input(INPUT_POST,'email');
    $password = filter_input(INPUT_POST,'password');

    $pseudo = is_string($pseudo) ? trim($pseudo) : '';
    $email = is_string($email) ? trim($email) : '';
    $password = is_string($password) ? trim($password) : '';

    if (empty($pseudo) || empty($email) || empty($password)) {

      $this->msgError = "Veuillez remplir tous les champs";

    } else {

      $userEmail = $this->userModel->getUserByEmail( $email );
      $userPseudo = $this->userModel->getUserByPseudo( $pseudo );

      if ($userEmail === null || $userPseudo === null) {

        $this->msgError = "Impossible de verifier votre compte";

      } elseif ($userEmail || $userPseudo) {

        $this->msgError = "Un utilisateur existe déjà avec ce pseudo ou email";

      } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->userModel->adduser($email, $password, $pseudo);

        if ($userId !== false) {

          $_SESSION['user'] = [
            'id'=> $userId,
            'pseudo'=> $pseudo,
            'isAdmin' => false
          ];

          header('Location: index.php');
          exit;

        }

        $this->msgError = "Impossible d'ajouter l'utilisateur";

      }

    }

    require_once 'src/View/signup.php';
  }

  private function signIn(): void {

    $email = filter_input(INPUT_POST,'email');
    $password = filter_input(INPUT_POST,'password');

    if (empty($email) || empty($password)) {

      $this->msgError = "Merci de remplir tous le champs";

    } else {

      $user = $this->userModel->getUserByEmail( $email );

      if ( $user === null ) {

        $this->msgError = "impossible de verifier votre comptre";

      } elseif (!$user || !password_verify($password, $user['user_password'])) {

        $this->msgError = "email ou mdp incorrects";

      } else {

        $_SESSION['user'] = [

          'id'        => $user['user_id'],
          'pseudo'    => $user['user_pseudo'],
          'is_admin'  => $user['user_is_admin'],
        ];

        header('Location: index.php');
        exit;
      }
    }

    require_once 'src/View/signin.php';
  }

  private function logOut(): void {

    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
  }
}