<?php 
    namespace App\models;
    use Container\Dic;
    use Helper\Build\Database;
    class ProduitsModel extends Model{
        protected string $table = 'products';
        public $category_id;
        public $name;
        public $description;
        public $price;

        public function save()
        {
            $query = "INSERT INTO {$this->table}(category_id, name, description, price) VALUES (:category_id, :name, :description, :price)";
            $params = [
                ':category_id' => $this->category_id,
                ':name' => $this->name,
                ':description' => $this->description,
                ':price' => $this->price
            ];
            Dic::get(Database::class)->prepare($query, $params);
            return;
        }
    }
?>