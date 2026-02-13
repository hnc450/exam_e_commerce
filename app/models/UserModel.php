<?php 
 namespace App\models;

use Container\Dic;
use Helper\Build\Database;

 class UserModel extends Model {
        protected string $table = 'users';
        public $name;
        public $email;
        public $password;

        public function save()
        {
            $query = "INSERT INTO {$this->table}(name, email, password) VALUES (:name, :email, :password)";
            $params = [
                ':name' => $this->name,
                ':email' => $this->email,
                ':password' => $this->password
            ];
            $stmt = Dic::get(Database::class)->prepare($query, $params);
            return true;
        }

        
 }
?>