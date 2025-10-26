<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Order.php';

$database = new Database();
$db = $database->getConnection();

$order = new Order($db);

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->customer_name) &&
    !empty($data->customer_phone) &&
    !empty($data->order_details) &&
    !empty($data->total_amount)
) {
    $order->customer_name = $data->customer_name;
    $order->customer_email = $data->customer_email ?? '';
    $order->customer_phone = $data->customer_phone;
    $order->order_details = json_encode($data->order_details);
    $order->total_amount = $data->total_amount;

    if($order->create()) {
        http_response_code(201);
        echo json_encode(array(
            "message" => "Order was created successfully.",
            "order_id" => $db->lastInsertId()
        ));
        
        // Send email notification (optional)
        sendOrderNotification($order);
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create order."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create order. Data is incomplete."));
}

function sendOrderNotification($order) {
    $to = "admin@artisanstationery.com";
    $subject = "New Order Received - Artisan Stationery";
    
    $message = "
    <html>
    <head>
        <title>New Order Notification</title>
    </head>
    <body>
        <h2>New Order Received</h2>
        <p><strong>Customer Name:</strong> {$order->customer_name}</p>
        <p><strong>Customer Email:</strong> {$order->customer_email}</p>
        <p><strong>Customer Phone:</strong> {$order->customer_phone}</p>
        <p><strong>Total Amount:</strong> ₹{$order->total_amount}</p>
        <p><strong>Order Details:</strong></p>
        <pre>{$order->order_details}</pre>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: orders@artisanstationery.com" . "\r\n";
    
    mail($to, $subject, $message, $headers);
}
?>