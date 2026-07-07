<?php

require __DIR__.'/vendor/autoload.php';

use Algolia\AlgoliaSearch\Api\SearchClient;

$appId = 'HL1X29STRH';
$apiKey = 'a92709fe1bf8f33f99967404ed386e2a';

echo "Testing connection to Algolia...\n";

// Test 1: Default client
try {
    echo "Test 1: Default client... ";
    $client = SearchClient::create($appId, $apiKey);
    $indices = $client->listIndices();
    echo "SUCCESS!\n";
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

// Test 2: Direct curl to isalive
echo "Test 2: Direct curl to isalive... ";
$ch = curl_init("https://$appId-dsn.algolia.net/1/isalive");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL check for testing
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($response) {
    echo "SUCCESS! Response: $response\n";
} else {
    echo "FAILED: $err\n";
}

// Test 3: Check for proxy in PHP
echo "Test 3: Checking for proxy in PHP... ";
echo "HTTP_PROXY: " . getenv('HTTP_PROXY') . "\n";
echo "HTTPS_PROXY: " . getenv('HTTPS_PROXY') . "\n";
