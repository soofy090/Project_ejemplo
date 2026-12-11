<?php
  class Product{
  private $dbh;
  private $product_code;
   private $category_code;
  private $product_name;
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

   
    public function __construct3($product_code, $category_code, $product_name){
      $this->product_code = $product_code;
       $this->category_code = $category_code;
      $this->product_name = $product_name;
    }

   #Codigo Producto
        public function setProductCode($product_code){
            $this->product_code = $product_code;
        }
        public function getProductCode(){
            return $this->product_code;
        }

    #Codigo Categoria
        public function setCategoryCode($category_code){
            $this->category_code = $category_code;
        }
        public function getCategoryCode(){
            return $this->category_code;
        }


    #Nombre del Producto
        public function setProductName($product_name){
            $this->product_name = $product_name;
        }
        public function getProductName(){
            return $this->product_name;
        }

     #Nombre de la Categoria
        public function setCategoryName($category_name){
            $this->category_name = $category_name;
        }
        public function getCategoryName(){
            return $this->category_name;
        }

        //Metodos de Persistencia a la DB (CRUD)
       
        // C: (Create). Registrar Producto
        public function create_product(){
          try{
                  $code = $this->getProductCode();
        if ($code === null) {
            $code = $this->dbh->query('SELECT COALESCE(MAX(product_code), 0) + 1 FROM PRODUCTS')->fetchColumn();
        }

        
            $sql = 'INSERT INTO PRODUCTS (category_code, product_code, product_name) VALUES (:categoryCode, :productCode, :productName)';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('categoryCode', $this->getCategoryCode());
            $stmt->bindValue('productCode', $code);
            $stmt->bindValue('productName', $this->getProductName());
            $stmt->execute();
          } catch (Exception$e) {
            die($e->getMessage());
          }
        }
        // R:(Read). Consultar Productos
        public function read_products(){
          try{
            $products = [];
            $sql = 'SELECT p.product_code, p.product_name, p.category_code, c.category_name
                    FROM PRODUCTS AS p
                    INNER JOIN CATEGORIES AS c ON p.category_code = c.category_code';
            $stmt = $this->dbh->query($sql);
            foreach ($stmt->fetchAll() as $productDb) {
              $product = new Product;
              $product->setProductCode($productDb['product_code']);
              $product->setProductName($productDb['product_name']);
              $product->setCategoryCode($productDb['category_code']);
              $product->setCategoryName($productDb['category_name']);
                array_push($products, $product);
            }
            return $products;
          } catch (Exception $e) {
            die($e->getMessage());
          }
        }
        // R: (Read). Consultar un Producto
       public function getproduct_bycode($productCode){
            try {
                $sql = "SELECT p.product_code, p.product_name, p.category_code, c.category_name
                    FROM PRODUCTS AS p
                    INNER JOIN CATEGORIES AS c ON p.category_code = c.category_code
                    WHERE p.product_code=:productCode";
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('productCode', $productCode);
                 $stmt->execute();
                 $productDb = $stmt->fetch();
                 $product = new Product;
                 $product->setProductCode($productDb['product_code']);
                 $product->setProductName($productDb['product_name']);
                 $product->setCategoryCode($productDb['category_code']);
                 $product->setCategoryName($productDb['category_name']);
                 return $product;
            } catch (Exception $e) {
                die($e->getMessage());
            }
       }
            //U: (Update). Actualizar Producto
            public function update_product(){
              try {
                $sql = 'UPDATE PRODUCTS SET
                             category_code = :categoryCode,
                             product_name = :productName 
                      WHERE product_code = :productCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('categoryCode', $this->getCategoryCode());
                $stmt->bindValue('productName', $this->getProductName());
                 $stmt->bindValue('productCode', $this->getProductCode());
                $stmt->execute();
              } catch (Exception $e) {
               die($e->getMessage());

            }
        }
        // D: (Delete). Eliminar Rol
        public function delete_product($productCode){
          try{
            $sql = 'DELETE FROM PRODUCTS WHERE product_code = :productCode';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('productCode', $productCode);
            $stmt->execute();
          } catch(Exception $e) {
            die($e->getMessage());
          }
        }
  }
?>