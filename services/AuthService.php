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

        public function logout(){
            unset($_SESSION['user']);
            Dic::get(Controller::class)->redirect('/login');
        }

        public function isAuth(){
            return isset($_SESSION['user']) && !empty($_SESSION['user']);
        }
        
        public function isAdmin(){
            return $this->isAuth() && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
        }
    }
?>