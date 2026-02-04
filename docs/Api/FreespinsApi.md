# IPlayGamesApiClient\FreespinsApi

API endpoints for standalone freespin management

All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelAStandaloneFreespin()**](FreespinsApi.md#cancelAStandaloneFreespin) | **POST** /api/v1/freespins/{freespin_id}/cancel | Cancel a standalone freespin |
| [**createAStandaloneFreespin()**](FreespinsApi.md#createAStandaloneFreespin) | **POST** /api/v1/freespins | Create a standalone freespin |


## `cancelAStandaloneFreespin()`

```php
cancelAStandaloneFreespin($freespin_id, $cancel_a_standalone_freespin_request): \IPlayGamesApiClient\Model\CancelAStandaloneFreespin200Response
```

Cancel a standalone freespin

Cancel an existing freespin for a player. This will attempt to cancel the freespin at the provider level (if supported) and mark it as cancelled in our system.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\FreespinsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$freespin_id = campaign_abc; // string | The freespin campaign ID.
$cancel_a_standalone_freespin_request = new \IPlayGamesApiClient\Model\CancelAStandaloneFreespinRequest(); // \IPlayGamesApiClient\Model\CancelAStandaloneFreespinRequest

try {
    $result = $apiInstance->cancelAStandaloneFreespin($freespin_id, $cancel_a_standalone_freespin_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FreespinsApi->cancelAStandaloneFreespin: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **freespin_id** | **string**| The freespin campaign ID. | |
| **cancel_a_standalone_freespin_request** | [**\IPlayGamesApiClient\Model\CancelAStandaloneFreespinRequest**](../Model/CancelAStandaloneFreespinRequest.md)|  | [optional] |

### Return type

[**\IPlayGamesApiClient\Model\CancelAStandaloneFreespin200Response**](../Model/CancelAStandaloneFreespin200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAStandaloneFreespin()`

```php
createAStandaloneFreespin($create_a_standalone_freespin_request): \IPlayGamesApiClient\Model\CreateAStandaloneFreespin201Response
```

Create a standalone freespin

Issue free spins to a player for a specific game without starting a game session. The player can use these freespins when they next start a game session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\FreespinsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_a_standalone_freespin_request = new \IPlayGamesApiClient\Model\CreateAStandaloneFreespinRequest(); // \IPlayGamesApiClient\Model\CreateAStandaloneFreespinRequest

try {
    $result = $apiInstance->createAStandaloneFreespin($create_a_standalone_freespin_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FreespinsApi->createAStandaloneFreespin: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_a_standalone_freespin_request** | [**\IPlayGamesApiClient\Model\CreateAStandaloneFreespinRequest**](../Model/CreateAStandaloneFreespinRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\CreateAStandaloneFreespin201Response**](../Model/CreateAStandaloneFreespin201Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
