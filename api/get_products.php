<?php
header('Content-Type: application/json');

// Configuration (Shared with shopify_update.php)
$shop_url = 'foodeza-3.myshopify.com';
$access_token = 'YOUR_SHOPIFY_ACCESS_TOKEN'; // Replace with your token

$url = "https://{$shop_url}/admin/api/2024-01/products.json?limit=10"; // Limit to 10 for demo

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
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
    // Pass through the Shopify response
    echo $response;
} else {
    echo json_encode([
        'success' => false,
        'message' => "Shopify Error (Code $http_code)"
    ]);
}
