# IPlayGamesApiClient\GamesApi

API endpoints for games catalog

All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getApiV1GamesId()**](GamesApi.md#getApiV1GamesId) | **GET** /api/v1/games/{id} |  |
| [**listGames()**](GamesApi.md#listGames) | **GET** /api/v1/games | List games |


## `getApiV1GamesId()`

```php
getApiV1GamesId($id)
```





### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GamesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the game.

try {
    $apiInstance->getApiV1GamesId($id);
} catch (Exception $e) {
    echo 'Exception when calling GamesApi->getApiV1GamesId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the game. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGames()`

```php
listGames($search, $producer_id, $provider, $type, $per_page, $list_games_request): \IPlayGamesApiClient\Model\ListGames200Response
```

List games

Get a list of available games for the operator

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GamesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$search = sweet bonanza; // string | Search games by name.
$producer_id = 1; // int | Filter by producer ID.
$provider = nuxgaming; // string | Filter by provider slug.
$type = slot; // string | Filter by game type.
$per_page = 20; // string | Number of results per page or \"all\" for all results.
$list_games_request = new \IPlayGamesApiClient\Model\ListGamesRequest(); // \IPlayGamesApiClient\Model\ListGamesRequest

try {
    $result = $apiInstance->listGames($search, $producer_id, $provider, $type, $per_page, $list_games_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GamesApi->listGames: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **search** | **string**| Search games by name. | [optional] |
| **producer_id** | **int**| Filter by producer ID. | [optional] |
| **provider** | **string**| Filter by provider slug. | [optional] |
| **type** | **string**| Filter by game type. | [optional] |
| **per_page** | **string**| Number of results per page or \&quot;all\&quot; for all results. | [optional] |
| **list_games_request** | [**\IPlayGamesApiClient\Model\ListGamesRequest**](../Model/ListGamesRequest.md)|  | [optional] |

### Return type

[**\IPlayGamesApiClient\Model\ListGames200Response**](../Model/ListGames200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
