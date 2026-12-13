<?php


class Product{
   public string $name;
   public float $price;
   public int $quantity;

   public function __construct(string $name, float $price, int $quantity){
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }
}

class ShoppingCart{
   public $productList =[];
   public float $totalAmount;

   public function addProduct(Product $product){
      $this->productList[] = $product;
   }

   public function getProductList(){
      return $this->productList;
   }

   public function calculateTotalAmount(){
      $this->totalAmount = 0;
      foreach($this->productList as $product){
         $this->totalAmount += $product->price * $product->quantity;
      }
      return $this->totalAmount;
   }

   public function saveToMysql(){
      echo 'Shopiing cart will be save into Mysql DB';
   }

   public function saveToMongo(){
      echo 'Shopiing cart will be save into Mongo DB';
   }

   public function saveToFile(){
      echo 'Shopiing cart will be save into File DB';
   }
}

abstract class DBPersistanse{
   abstract public function save(ShoppingCart $cart);
}

class SaveToMysql{
   public function save(ShoppingCart $cart){
       echo 'Shopiing cart will be save into Mysql DB'. PHP_EOL;;
   }
}

class SaveToMongoDB{
   public function save(ShoppingCart $cart){
       echo 'Shopiing cart will be save into Mongo DB'. PHP_EOL;;
   }
}

class SaveToFile{
   public function save(ShoppingCart $cart){
       echo 'Shopiing cart will be save into File'. PHP_EOL;;
   }
}

class Main{
   public static function run(){
      $product1 = new Product("Phone", 1000, 2);
      $product2 = new Product("TV", 2000, 1);

      $shoppinCart = new ShoppingCart();
      $shoppinCart->addProduct($product1);
      $shoppinCart->addProduct($product2);

      echo $shoppinCart->calculateTotalAmount(). PHP_EOL; 

      //$shoppinCart->saveToFile();
      $mysqlStoreage = new SaveToMysql();
      $mysqlStoreage->save($shoppinCart);

      $mysqlStoreage = new SaveToMongoDB();
      $mysqlStoreage->save($shoppinCart);

      $mysqlStoreage = new SaveToFile();
      $mysqlStoreage->save($shoppinCart);



   }
}

//Main::run();
$result = [];
print_r(test($result, "", 3,3));
function test(&$result, $str, $n, $m){
   if($n == 0 && $m == 0){
      $result[] = $str;
      //return $result;
   }

   if($n > 0){
     test($result, $str."(", $n-1, $m);
   }
   if($m > $n){
      test($result, $str.")", $n, $m-1);
   }

   return $result;

}