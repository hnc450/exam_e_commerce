<?php 
    namespace Service;

use App\controllers\Controller;
use App\View;
use Container\Dic;

    class AuthService {
  

         public function auth($credentials){
            $_SESSION['user'] = $credentials;
         }

         public function isLogin(){
           if(isset($_SESSION['user'])&& !empty($_SESSION['user'])){
            Dic::get(Controller::class)->redirect('/');
           }
         }
    }
?>