<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Contact.php';
include_once '../models/Order.php';

$database = new Database();
$db = $database->getConnection();

$contact = new Contact($db);
$order = new Order($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->phone)) {
    
    // Save contact inquiry
    $contact->name = $data->name;
    $contact->email = $data->email ?? '';
    $contact->phone = $data->phone;
    $contact->message = $data->message ?? '';
    
    $contact_success = $contact->create();
    
    // Save order if order details are provided
    $order_success = true;
    if(!empty($data->order_details) && !empty($data->total_amount)) {
        $order->customer_name = $data->name;
        $order->customer_email = $data->email ?? '';
        $order->customer_phone = $data->phone;
        $order->order_details = json_encode($data->order_details);
        $order->total_amount = $data->total_amount;
        
        $order_success = $order->create();
    }
    
    if($contact_success && $order_success) {
        http_response_code(201);
        echo json_encode(array(
            "message" => "Contact inquiry and order were created successfully.",
            "contact_id" => $db->lastInsertId()
        ));
        
        // Send notification email
        sendContactNotification($contact, $data->order_details ?? null);
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create inquiry."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create inquiry. Data is incomplete."));
}

function sendContactNotification($contact, $order_details = null) {
    $to = "admin@artisanstationery.com";
    $subject = "New Contact Inquiry - Artisan Stationery";
    
    $message = "
    <html>
    <head>
        <title>New Contact Inquiry</title>
    </head>
    <body>
        <h2>New Contact Inquiry Received</h2>
        <p><strong>Name:</strong> {$contact->name}</p>
        <p><strong>Email:</strong> {$contact->email}</p>
        <p><strong>Phone:</strong> {$contact->phone}</p>
        <p><strong>Message:</strong> {$contact->message}</p>
    ";
    
    if($order_details) {
        $message .= "<h3>Order Details:</h3>";
        $message .= "<pre>" . json_encode($order_details, JSON_PRETTY_PRINT) . "</pre>";
    }
    
    $message .= "
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: inquiries@artisanstationery.com" . "\r\n";
    
    mail($to, $subject, $message, $headers);
}
?>