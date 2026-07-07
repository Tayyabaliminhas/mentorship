<?php

require __DIR__.'/vendor/autoload.php';

use Algolia\AlgoliaSearch\Api\SearchClient;

$appId = 'HL1X29STRH';
$apiKey = 'a92709fe1bf8f33f99967404ed386e2a';

try {
    echo "Attempting to connect to Algolia...\n";
    $client = SearchClient::create($appId, $apiKey);
    $indices = $client->listIndices();
    echo "Connection successful!\n";
    echo "Indices found: " . count($indices['items']) . "\n";
} catch (Exception $e) {
    echo "Connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
