<?php 
  namespace App\controllers;

use App\models\UserModel;
use App\View;
use Container\Dic;
use Helper\Build\Database;
use Service\AuthService;

 class UserController extends Controller {
    public function login(){
        $errors = [];
  
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
          $email = $this->sanitaze($_POST['email']);
          $password = $this->sanitaze($_POST['password']);
  
          if(empty($email)){
            $errors[] = "L'adresse e-mail est requise";
          }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = "L'adresse e-mail n'est pas valide";
          }
  
          if(empty($password)){
            $errors[] = "Le mot de passe est requis";
          }
  
          if(empty($errors)){
           
              $user = Dic::get(Database::class)->prepare("SELECT * FROM users WHERE email = ?", [$email])->fetch();
          
            
              if($user && password_verify($password, $user['password'])){
             
                Dic::get(AuthService::class)->auth($user);
              
                $this->redirect('/');
              }else{
                $errors[] = "Les identifiants sont incorrects";
              }
          }
        }
  
        View::view('login', compact('errors'));
    }

    public function register(){
      $errors = [];
      $old = [];

      if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $firstname = $this->sanitaze($_POST['firstname']);
        $email = $this->sanitaze($_POST['email']);
        $password = $this->sanitaze($_POST['password']);

        $old = compact('firstname','email');

        if(empty($firstname)){
          $errors[] = "Le prénom est requis";
        }

        if(empty($email)){
          $errors[] = "L'adresse e-mail est requise";
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          $errors[] = "L'adresse e-mail n'est pas valide";
        }

        if(empty($password)){
          $errors[] = "Le mot de passe est requis";
        }elseif(strlen($password) < 6){
          $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
        }

        if(empty($errors)){
            $user = new UserModel();
            $user->name = $firstname;
            $user->email = $email;
            $user->password = password_hash($password, PASSWORD_DEFAULT);
            $user->save();  
            $this->redirect('/login');
        }
      }

      View::view('register', compact('errors', 'old'));
    }

    public function index()
    {
      $current = Dic::get(AuthService::class)->isAuth() ? $_SESSION['user'] : $this->redirect('/login');
      View::view('user.index',['current' => $current]);
    }
 }
?>