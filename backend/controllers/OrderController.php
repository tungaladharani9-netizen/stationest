<?php
class OrderController {
    private $orderModel;
    
    public function __construct($orderModel) {
        $this->orderModel = $orderModel;
    }
    
    public function getAllOrders() {
        try {
            $stmt = $this->orderModel->read();
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $orders];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching orders: ' . $e->getMessage()];
        }
    }
    
    public function getOrderById($id) {
        try {
            $this->orderModel->id = $id;
            if ($this->orderModel->readSingle()) {
                $order = [
                    'id' => $this->orderModel->id,
                    'customer_name' => $this->orderModel->customer_name,
                    'customer_email' => $this->orderModel->customer_email,
                    'customer_phone' => $this->orderModel->customer_phone,
                    'total_amount' => $this->orderModel->total_amount,
                    'order_details' => json_decode($this->orderModel->order_details, true),
                    'status' => $this->orderModel->status,
                    'created_at' => $this->orderModel->created_at
                ];
                return ['success' => true, 'data' => $order];
            } else {
                return ['success' => false, 'message' => 'Order not found'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching order: ' . $e->getMessage()];
        }
    }
    
    public function createOrder($data) {
        try {
            // Validate required fields
            if (empty($data['customer_name']) || empty($data['customer_phone']) || empty($data['order_details']) || empty($data['total_amount'])) {
                return ['success' => false, 'message' => 'Missing required fields'];
            }
            
            $this->orderModel->customer_name = $data['customer_name'];
            $this->orderModel->customer_email = $data['customer_email'] ?? '';
            $this->orderModel->customer_phone = $data['customer_phone'];
            $this->orderModel->order_details = json_encode($data['order_details']);
            $this->orderModel->total_amount = $data['total_amount'];
            
            if ($this->orderModel->create()) {
                $order_id = $this->orderModel->id;
                
                // Send notification (optional)
                $this->sendOrderNotification($order_id);
                
                return [
                    'success' => true, 
                    'message' => 'Order created successfully', 
                    'order_id' => $order_id
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to create order'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error creating order: ' . $e->getMessage()];
        }
    }
    
    public function updateOrderStatus($id, $status) {
        try {
            $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
            if (!in_array($status, $valid_statuses)) {
                return ['success' => false, 'message' => 'Invalid order status'];
            }
            
            $this->orderModel->id = $id;
            $this->orderModel->status = $status;
            
            if ($this->orderModel->updateStatus()) {
                return ['success' => true, 'message' => 'Order status updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update order status'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating order status: ' . $e->getMessage()];
        }
    }
    
    public function deleteOrder($id) {
        try {
            $this->orderModel->id = $id;
            if ($this->orderModel->delete()) {
                return ['success' => true, 'message' => 'Order deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete order'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error deleting order: ' . $e->getMessage()];
        }
    }
    
    public function getOrdersByStatus($status) {
        try {
            $stmt = $this->orderModel->read();
            $all_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $filtered_orders = array_filter($all_orders, function($order) use ($status) {
                return $order['status'] === $status;
            });
            return ['success' => true, 'data' => array_values($filtered_orders)];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching orders by status: ' . $e->getMessage()];
        }
    }
    
    public function getOrdersByCustomer($phone) {
        try {
            $stmt = $this->orderModel->read();
            $all_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $customer_orders = array_filter($all_orders, function($order) use ($phone) {
                return $order['customer_phone'] === $phone;
            });
            return ['success' => true, 'data' => array_values($customer_orders)];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching customer orders: ' . $e->getMessage()];
        }
    }
    
    private function sendOrderNotification($order_id) {
        // This would typically send an email or other notification
        // For now, we'll just log it
        error_log("New order created: #" . $order_id);
        
        // Example email sending (uncomment and configure if needed)
        /*
        $to = "admin@artisanstationery.com";
        $subject = "New Order Received - #" . $order_id;
        $message = "A new order has been received. Order ID: #" . $order_id;
        mail($to, $subject, $message);
        */
    }
    
    public function getOrderStatistics() {
        try {
            $stmt = $this->orderModel->read();
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $stats = [
                'total_orders' => count($orders),
                'total_revenue' => 0,
                'pending_orders' => 0,
                'completed_orders' => 0,
                'cancelled_orders' => 0
            ];
            
            foreach ($orders as $order) {
                $stats['total_revenue'] += $order['total_amount'];
                
                switch ($order['status']) {
                    case 'pending':
                        $stats['pending_orders']++;
                        break;
                    case 'completed':
                        $stats['completed_orders']++;
                        break;
                    case 'cancelled':
                        $stats['cancelled_orders']++;
                        break;
                }
            }
            
            return ['success' => true, 'data' => $stats];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching order statistics: ' . $e->getMessage()];
        }
    }
}
?>