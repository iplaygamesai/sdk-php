# IPlayGamesApiClient\GameTransactionsApi



All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getTransactionDetails()**](GameTransactionsApi.md#getTransactionDetails) | **GET** /api/v1/game-transactions/{id} | Get transaction details |
| [**getTransactionHistory()**](GameTransactionsApi.md#getTransactionHistory) | **GET** /api/v1/game-transactions | Get transaction history |


## `getTransactionDetails()`

```php
getTransactionDetails($id): string
```

Get transaction details

Retrieve detailed information about a specific transaction

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GameTransactionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 789; // int | The ID of the transaction.

try {
    $result = $apiInstance->getTransactionDetails($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GameTransactionsApi->getTransactionDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The ID of the transaction. | |

### Return type

**string**

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `text/plain`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTransactionHistory()`

```php
getTransactionHistory($player_id, $game_id, $type, $from_date, $to_date, $limit, $offset): \IPlayGamesApiClient\Model\GetTransactionHistory200Response
```

Get transaction history

Retrieve a list of game transactions for the authenticated operator

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GameTransactionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$player_id = player_456; // string | Filter by player ID.
$game_id = 123; // int | Filter by game ID.
$type = bet; // string | Filter by transaction type (bet, win, rollback).
$from_date = 2024-01-01T00:00:00Z; // string | Filter transactions from date (ISO 8601).
$to_date = 2024-01-31T23:59:59Z; // string | Filter transactions to date (ISO 8601).
$limit = 50; // int | Number of results per page. Default: 100.
$offset = 100; // int | Number of results to skip. Default: 0.

try {
    $result = $apiInstance->getTransactionHistory($player_id, $game_id, $type, $from_date, $to_date, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GameTransactionsApi->getTransactionHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **player_id** | **string**| Filter by player ID. | [optional] |
| **game_id** | **int**| Filter by game ID. | [optional] |
| **type** | **string**| Filter by transaction type (bet, win, rollback). | [optional] |
| **from_date** | **string**| Filter transactions from date (ISO 8601). | [optional] |
| **to_date** | **string**| Filter transactions to date (ISO 8601). | [optional] |
| **limit** | **int**| Number of results per page. Default: 100. | [optional] |
| **offset** | **int**| Number of results to skip. Default: 0. | [optional] |

### Return type

[**\IPlayGamesApiClient\Model\GetTransactionHistory200Response**](../Model/GetTransactionHistory200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
