<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../models/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

// Check if specific product ID is requested
if(isset($_GET['id'])) {
    $product->id = $_GET['id'];
    if($product->readSingle()) {
        $product_arr = array(
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'category' => $product->category,
            'image_url' => $product->image_url,
            'stock_quantity' => $product->stock_quantity,
            'created_at' => $product->created_at
        );
        echo json_encode($product_arr);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Product not found."));
    }
} 
// Check if featured products are requested
else if(isset($_GET['featured'])) {
    $stmt = $product->readFeatured();
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $products_arr = array();
        $products_arr["products"] = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $product_item = array(
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image_url' => $image_url,
                'stock_quantity' => $stock_quantity
            );
            
            array_push($products_arr["products"], $product_item);
        }
        
        echo json_encode($products_arr["products"]);
    } else {
        echo json_encode(array());
    }
}
// Check if search is requested
else if(isset($_GET['search'])) {
    $keywords = $_GET['search'];
    $stmt = $product->search($keywords);
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $products_arr = array();
        $products_arr["products"] = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $product_item = array(
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image_url' => $image_url,
                'stock_quantity' => $stock_quantity
            );
            
            array_push($products_arr["products"], $product_item);
        }
        
        echo json_encode($products_arr["products"]);
    } else {
        echo json_encode(array());
    }
}
// Check if category filter is requested
else if(isset($_GET['category'])) {
    $category = $_GET['category'];
    $stmt = $product->readByCategory($category);
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $products_arr = array();
        $products_arr["products"] = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $product_item = array(
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image_url' => $image_url,
                'stock_quantity' => $stock_quantity
            );
            
            array_push($products_arr["products"], $product_item);
        }
        
        echo json_encode($products_arr["products"]);
    } else {
        echo json_encode(array());
    }
}
// Return all products
else {
    $stmt = $product->read();
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $products_arr = array();
        $products_arr["products"] = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $product_item = array(
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image_url' => $image_url,
                'stock_quantity' => $stock_quantity
            );
            
            array_push($products_arr["products"], $product_item);
        }
        
        echo json_encode($products_arr["products"]);
    } else {
        echo json_encode(array());
    }
}
?>