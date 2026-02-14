<?php

use App\controllers\Controller;
use Router\Router;

  Router::get('/api',function(){
    Controller::status(200)->json(['message' => 'home api']);
  })
  ;

  Router::post('/api/orders', function(){
    $body = json_decode(file_get_contents('php://input'), true);
    if (!$body || empty($body['items']) || !is_array($body['items'])) {
      Controller::status(400)->json(['error' => 'Invalid payload']);
      return;
    }
    $db = \Container\Dic::get(\Helper\Build\Database::class);
    $items = $body['items'];
    $customer_name = isset($body['customer_name']) ? strip_tags($body['customer_name']) : null;
    $customer_email = isset($body['customer_email']) ? strip_tags($body['customer_email']) : null;
    $user_id = isset($_SESSION['user']['id']) ? intval($_SESSION['user']['id']) : null;

    $total = 0;
    foreach($items as $it){
      $qty = intval($it['quantity'] ?? 0);
      $price = floatval($it['price'] ?? 0);
      $total += $qty * $price;
    }

    // create order
    $db->prepare("INSERT INTO orders (user_id, customer_name, customer_email, total, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())", [$user_id, $customer_name, $customer_email, $total]);
    $order_id = $db->lastInsertId();

    // insert items
    $stmt = null;
    foreach($items as $it){
      $product_id = intval($it['product_id']);
      $qty = intval($it['quantity']);
      $price = floatval($it['price']);
      $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)", [$order_id, $product_id, $qty, $price]);
    }

    Controller::status(201)->json(['success' => true, 'order_id' => $order_id]);
  });
?>