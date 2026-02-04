# IPlayGamesApiClient\GameSessionsApi



All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**endAGameSession()**](GameSessionsApi.md#endAGameSession) | **POST** /api/v1/game-sessions/{session_id}/end | End a game session |
| [**getSessionStatus()**](GameSessionsApi.md#getSessionStatus) | **GET** /api/v1/game-sessions/{session_id}/status | Get session status |
| [**startAGameSession()**](GameSessionsApi.md#startAGameSession) | **POST** /api/v1/game-sessions/start | Start a game session |


## `endAGameSession()`

```php
endAGameSession($session_id): \IPlayGamesApiClient\Model\EndAGameSession200Response
```

End a game session

Terminate an active game session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GameSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$session_id = abc123; // string | The session ID to end.

try {
    $result = $apiInstance->endAGameSession($session_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GameSessionsApi->endAGameSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **session_id** | **string**| The session ID to end. | |

### Return type

[**\IPlayGamesApiClient\Model\EndAGameSession200Response**](../Model/EndAGameSession200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSessionStatus()`

```php
getSessionStatus($session_id): \IPlayGamesApiClient\Model\GetSessionStatus200Response
```

Get session status

Retrieve the current status of a game session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GameSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$session_id = abc123; // string | The session ID.

try {
    $result = $apiInstance->getSessionStatus($session_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GameSessionsApi->getSessionStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **session_id** | **string**| The session ID. | |

### Return type

[**\IPlayGamesApiClient\Model\GetSessionStatus200Response**](../Model/GetSessionStatus200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `startAGameSession()`

```php
startAGameSession($start_a_game_session_request): \IPlayGamesApiClient\Model\StartAGameSession201Response
```

Start a game session

Initialize a new game session for a player

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\GameSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$start_a_game_session_request = new \IPlayGamesApiClient\Model\StartAGameSessionRequest(); // \IPlayGamesApiClient\Model\StartAGameSessionRequest

try {
    $result = $apiInstance->startAGameSession($start_a_game_session_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GameSessionsApi->startAGameSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **start_a_game_session_request** | [**\IPlayGamesApiClient\Model\StartAGameSessionRequest**](../Model/StartAGameSessionRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\StartAGameSession201Response**](../Model/StartAGameSession201Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
