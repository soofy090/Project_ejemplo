<?php
  class Category{
  private $dbh;
  private $category_code;
  private $category_name;


    public function __construct(){
      try {
            $this->dbh = DataBase::connection();
            $a = func_get_args();
            $i = func_num_args();
            if (method_exists($this, $f = '__construct' . $i)){
                call_user_func_array(array($this, $f), $a);
            }
        } catch (Exception $e) {
          die($e->getMessage());
        }
    }

    public function __construct0(){}
   
   
    #Constructor: Objeto02 parametros

   
    public function __construct2($category_code, $category_name){
      $this->category_code = $category_code;
      $this->category_name = $category_name;
    }

   #Codigo Categoria
        public function setCategoryCode($category_code){
            $this->category_code = $category_code;
        }
        public function getCategoryCode(){
            return $this->category_code;
        }

    #Nombre de la Categoria
        public function setCategoryName($category_name){
            $this->category_name = $category_name;
        }
        public function getCategoryName(){
            return $this->category_name;
        }


        //Metodos de Persistencia a la DB (CRUD)
       
        // C: (Create). Registrar Categoria
        public function create_category(){
          try{
              $code = $this->getCategoryCode();
            if ($code === null) {
                $code = $this->dbh->query('SELECT COALESCE(MAX(category_code), 0) + 1 FROM CATEGORIES')->fetchColumn();
            }

            $sql = 'INSERT INTO CATEGORIES (category_code, category_name) VALUES (:categoryCode, :categoryName)';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('categoryCode', $code);
            $stmt->bindValue('categoryName', $this->getCategoryName());
            $stmt->execute();
          } catch (Exception$e) {
            die($e->getMessage());
          }
        }
        // R:(Read). Consultar Categorias
        public function read_categories(){
          try{
            $categories = [];
            $stmt = $this->dbh->query('SELECT * FROM CATEGORIES');
            foreach ($stmt->fetchAll() as $categoryDb) {
              $category = new Category;
              $category->setCategoryCode($categoryDb['category_code']);
              $category->setCategoryName($categoryDb['category_name']);
              array_push($categories, $category);
            }
            return $categories;
          } catch (Exception $e) {
            die($e->getMessage());
          }
        }
        // R: (Read). Consultar una Categoria
       public function getcategory_bycode($categoryCode){
            try {
                $sql = "SELECT * FROM CATEGORIES WHERE category_code=:categoryCode";
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('categoryCode', $categoryCode);
                 $stmt->execute();
                 $categoryDb = $stmt->fetch();
                 $category = new Category;
                 $category->setCategoryCode($categoryDb['category_code']);
                 $category->setCategoryName($categoryDb['category_name']);
                 return $category;
            } catch (Exception $e) {
                die($e->getMessage());
            }
       }
            //U: (Update). Actualizar Categoria
            public function update_category(){
              try {
                $sql = 'UPDATE CATEGORIES SET
                             category_code = :categoryCode,
                             category_name = :categoryName 
                      WHERE category_code = :categoryCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('categoryCode', $this->getCategoryCode());
                $stmt->bindValue('categoryName', $this->getCategoryName());
                $stmt->execute();
              } catch (Exception $e) {
               die($e->getMessage());

            }
        }
        // D: (Delete). Eliminar Categoria
        public function delete_category($categoryCode){
          try{
            $sql = 'DELETE FROM CATEGORIES WHERE category_code = :categoryCode';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('categoryCode', $categoryCode);
            $stmt->execute();
          } catch(Exception $e) {
            die($e->getMessage());
          }
        }
  }
?>