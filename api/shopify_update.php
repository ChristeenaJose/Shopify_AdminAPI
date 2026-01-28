<?php
header('Content-Type: application/json');

// Configuration - In a real app, use environment variables
// Configuration
$shop_url = 'foodeza-3.myshopify.com';
$access_token = 'YOUR_SHOPIFY_ACCESS_TOKEN'; // Replace with your token

// 1. Auto-discover the first product to update
$get_url = "https://{$shop_url}/admin/api/2024-01/products.json?limit=1";
$ch_get = curl_init($get_url);
curl_setopt($ch_get, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch_get, CURLOPT_HTTPHEADER, ["X-Shopify-Access-Token: $access_token"]);
$get_response = curl_exec($ch_get);
curl_close($ch_get);

$product_data = json_decode($get_response, true);

if (empty($product_data['products'])) {
    echo json_encode(['success' => false, 'message' => 'No products found in store to update.']);
    exit;
}

$product_id = $product_data['products'][0]['id'];
$current_title = $product_data['products'][0]['title'];

// 2. Update that product
$url = "https://{$shop_url}/admin/api/2024-01/products/{$product_id}.json";

$update_data = [
    "product" => [
        "id" => $product_id,
        "title" => $current_title . " (Updated " . date("H:i") . ")"
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($update_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Shopify-Access-Token: $access_token",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(['success' => false, 'message' => "cURL Error: $error"]);
} elseif ($http_code >= 200 && $http_code < 300) {
    $shopify_data = json_decode($response, true);
    echo json_encode([
        'success' => true,
        'message' => 'Product updated successfully on Shopify!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => "Shopify Error (Code $http_code)"
    ]);
}
