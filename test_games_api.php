<?php
/**
 * Test script for GameHub API PHP SDK
 *
 * Usage: php test_games_api.php
 */

require_once(__DIR__ . '/vendor/autoload.php');

use GameHubApiClient\Api\GamesApi;
use GameHubApiClient\Configuration;
use GuzzleHttp\Client;

// Configuration
$apiKey = 'YOUR_API_TOKEN';
$baseUrl = 'https://gamehub.test'; // Change this to your actual API URL

// Setup configuration
$config = Configuration::getDefaultConfiguration()
    ->setAccessToken($apiKey)
    ->setHost($baseUrl);

// Create API instance with custom Guzzle client (to handle SSL for local dev)
$client = new Client([
    'verify' => false, // Disable SSL verification for local testing
    'timeout' => 30,
]);

$gamesApi = new GamesApi($client, $config);

echo "=== GameHub API PHP SDK Test ===\n\n";
echo "Base URL: {$baseUrl}\n";
echo "API Key: " . substr($apiKey, 0, 10) . "...\n\n";

try {
    echo "Fetching games list...\n";
    echo str_repeat('-', 80) . "\n\n";

    // Call listGames endpoint
    $response = $gamesApi->listGames();

    // Get the data array
    $games = $response->getData();
    $meta = $response->getMeta();

    echo "Total games: " . ($meta ? $meta->getTotal() : count($games)) . "\n";
    echo "Showing first 5 games:\n\n";

    $count = 0;
    foreach ($games as $game) {
        if ($count >= 5) break;

        echo sprintf(
            "  [%d] %s\n      Producer: %s | Category: %s | Type: %s\n      Currencies: %s\n\n",
            $game->getId(),
            $game->getTitle(),
            $game->getProducer() ?? 'N/A',
            $game->getCategory() ?? 'N/A',
            $game->getType() ?? 'N/A',
            implode(', ', array_slice($game->getCurrenciesSupported() ?? [], 0, 5))
        );
        $count++;
    }

    echo str_repeat('-', 80) . "\n";
    echo "SDK Test Passed!\n";

} catch (\GameHubApiClient\ApiException $e) {
    echo "API Exception: " . $e->getMessage() . "\n";
    echo "Response Body: " . $e->getResponseBody() . "\n";
    echo "HTTP Status: " . $e->getCode() . "\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
