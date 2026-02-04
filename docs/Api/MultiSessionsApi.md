# IPlayGamesApiClient\MultiSessionsApi



All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**endMultiSession()**](MultiSessionsApi.md#endMultiSession) | **POST** /api/v1/multi-sessions/{token}/end | End multi-session |
| [**getMultiSessionStatus()**](MultiSessionsApi.md#getMultiSessionStatus) | **GET** /api/v1/multi-sessions/{token}/status | Get multi-session status |
| [**startAMultiSession()**](MultiSessionsApi.md#startAMultiSession) | **POST** /api/v1/multi-sessions/start | Start a multi-session |


## `endMultiSession()`

```php
endMultiSession($token): \IPlayGamesApiClient\Model\EndMultiSession200Response
```

End multi-session

Close all active game sessions in a multi-session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\MultiSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$token = 550e8400-e29b-41d4-a716-446655440000; // string | The multi-session token.

try {
    $result = $apiInstance->endMultiSession($token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MultiSessionsApi->endMultiSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **token** | **string**| The multi-session token. | |

### Return type

[**\IPlayGamesApiClient\Model\EndMultiSession200Response**](../Model/EndMultiSession200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMultiSessionStatus()`

```php
getMultiSessionStatus($token): \IPlayGamesApiClient\Model\GetMultiSessionStatus200Response
```

Get multi-session status

Retrieve the current status and game list for a multi-session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\MultiSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$token = 550e8400-e29b-41d4-a716-446655440000; // string | The multi-session token.

try {
    $result = $apiInstance->getMultiSessionStatus($token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MultiSessionsApi->getMultiSessionStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **token** | **string**| The multi-session token. | |

### Return type

[**\IPlayGamesApiClient\Model\GetMultiSessionStatus200Response**](../Model/GetMultiSessionStatus200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `startAMultiSession()`

```php
startAMultiSession($start_a_multi_session_request): \IPlayGamesApiClient\Model\StartAMultiSession201Response
```

Start a multi-session

Create multiple game sessions at once for a swipeable interface. Returns a URL that can be loaded in the player's browser for a TikTok-style game discovery experience.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\MultiSessionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$start_a_multi_session_request = new \IPlayGamesApiClient\Model\StartAMultiSessionRequest(); // \IPlayGamesApiClient\Model\StartAMultiSessionRequest

try {
    $result = $apiInstance->startAMultiSession($start_a_multi_session_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MultiSessionsApi->startAMultiSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **start_a_multi_session_request** | [**\IPlayGamesApiClient\Model\StartAMultiSessionRequest**](../Model/StartAMultiSessionRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\StartAMultiSession201Response**](../Model/StartAMultiSession201Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
