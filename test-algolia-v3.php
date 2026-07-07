<?php

require __DIR__.'/vendor/autoload.php';

use Algolia\AlgoliaSearch\Api\SearchClient;

// Bypassing proxy at runtime
putenv('HTTP_PROXY=');
putenv('HTTPS_PROXY=');
unset($_SERVER['HTTP_PROXY']);
unset($_SERVER['HTTPS_PROXY']);

$appId = 'HL1X29STRH';
$apiKey = 'a92709fe1bf8f33f99967404ed386e2a';

echo "Testing connection to Algolia (Proxy Bypassed)...\n";

try {
    $client = SearchClient::create($appId, $apiKey);
    $indices = $client->listIndices();
    echo "SUCCESS! Connection established.\n";
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}
