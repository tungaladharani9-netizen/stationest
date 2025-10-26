<?php
class ProductController {
    private $productModel;
    
    public function __construct($productModel) {
        $this->productModel = $productModel;
    }
    
    public function getAllProducts() {
        try {
            $stmt = $this->productModel->read();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $products];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching products: ' . $e->getMessage()];
        }
    }
    
    public function getProductById($id) {
        try {
            $this->productModel->id = $id;
            if ($this->productModel->readSingle()) {
                $product = [
                    'id' => $this->productModel->id,
                    'name' => $this->productModel->name,
                    'description' => $this->productModel->description,
                    'price' => $this->productModel->price,
                    'category' => $this->productModel->category,
                    'image_url' => $this->productModel->image_url,
                    'stock_quantity' => $this->productModel->stock_quantity
                ];
                return ['success' => true, 'data' => $product];
            } else {
                return ['success' => false, 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching product: ' . $e->getMessage()];
        }
    }
    
    public function createProduct($data) {
        try {
            $this->productModel->name = $data['name'];
            $this->productModel->description = $data['description'];
            $this->productModel->price = $data['price'];
            $this->productModel->category = $data['category'];
            $this->productModel->image_url = $data['image_url'] ?? '';
            $this->productModel->stock_quantity = $data['stock_quantity'];
            
            if ($this->productModel->create()) {
                return ['success' => true, 'message' => 'Product created successfully', 'product_id' => $this->productModel->id];
            } else {
                return ['success' => false, 'message' => 'Failed to create product'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error creating product: ' . $e->getMessage()];
        }
    }
    
    public function updateProduct($id, $data) {
        try {
            $this->productModel->id = $id;
            if ($this->productModel->readSingle()) {
                $this->productModel->name = $data['name'] ?? $this->productModel->name;
                $this->productModel->description = $data['description'] ?? $this->productModel->description;
                $this->productModel->price = $data['price'] ?? $this->productModel->price;
                $this->productModel->category = $data['category'] ?? $this->productModel->category;
                $this->productModel->image_url = $data['image_url'] ?? $this->productModel->image_url;
                $this->productModel->stock_quantity = $data['stock_quantity'] ?? $this->productModel->stock_quantity;
                
                if ($this->productModel->update()) {
                    return ['success' => true, 'message' => 'Product updated successfully'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update product'];
                }
            } else {
                return ['success' => false, 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating product: ' . $e->getMessage()];
        }
    }
    
    public function deleteProduct($id) {
        try {
            $this->productModel->id = $id;
            if ($this->productModel->delete()) {
                return ['success' => true, 'message' => 'Product deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete product'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error deleting product: ' . $e->getMessage()];
        }
    }
    
    public function searchProducts($keywords) {
        try {
            $stmt = $this->productModel->search($keywords);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $products];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error searching products: ' . $e->getMessage()];
        }
    }
    
    public function getProductsByCategory($category) {
        try {
            $stmt = $this->productModel->readByCategory($category);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $products];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching products by category: ' . $e->getMessage()];
        }
    }
    
    public function getFeaturedProducts() {
        try {
            $stmt = $this->productModel->readFeatured();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $products];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching featured products: ' . $e->getMessage()];
        }
    }
}
?>