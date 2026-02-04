# IPlayGamesApiClient\WidgetManagementApi



All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bulkRevokeTokens()**](WidgetManagementApi.md#bulkRevokeTokens) | **POST** /api/v1/widget/tokens/bulk-revoke | Bulk revoke tokens |
| [**generateAWidgetToken()**](WidgetManagementApi.md#generateAWidgetToken) | **POST** /api/v1/widget/tokens | Generate a widget token |
| [**getDomainDetails()**](WidgetManagementApi.md#getDomainDetails) | **GET** /api/v1/widget/domains/{id} | Get domain details |
| [**getTokenDetails()**](WidgetManagementApi.md#getTokenDetails) | **GET** /api/v1/widget/tokens/{id} | Get token details |
| [**listRegisteredDomains()**](WidgetManagementApi.md#listRegisteredDomains) | **GET** /api/v1/widget/domains | List registered domains |
| [**listWidgetTokens()**](WidgetManagementApi.md#listWidgetTokens) | **GET** /api/v1/widget/tokens | List widget tokens |
| [**regenerateDomainToken()**](WidgetManagementApi.md#regenerateDomainToken) | **POST** /api/v1/widget/domains/{id}/regenerate-token | Regenerate domain token |
| [**registerANewDomain()**](WidgetManagementApi.md#registerANewDomain) | **POST** /api/v1/widget/domains | Register a new domain |
| [**removeADomain()**](WidgetManagementApi.md#removeADomain) | **DELETE** /api/v1/widget/domains/{id} | Remove a domain |
| [**revokeAToken()**](WidgetManagementApi.md#revokeAToken) | **DELETE** /api/v1/widget/tokens/{id} | Revoke a token |
| [**updateDomainSettings()**](WidgetManagementApi.md#updateDomainSettings) | **PUT** /api/v1/widget/domains/{id} | Update domain settings |


## `bulkRevokeTokens()`

```php
bulkRevokeTokens($bulk_revoke_tokens_request): \IPlayGamesApiClient\Model\BulkRevokeTokens200Response
```

Bulk revoke tokens

Revoke multiple widget tokens at once

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bulk_revoke_tokens_request = new \IPlayGamesApiClient\Model\BulkRevokeTokensRequest(); // \IPlayGamesApiClient\Model\BulkRevokeTokensRequest

try {
    $result = $apiInstance->bulkRevokeTokens($bulk_revoke_tokens_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->bulkRevokeTokens: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bulk_revoke_tokens_request** | [**\IPlayGamesApiClient\Model\BulkRevokeTokensRequest**](../Model/BulkRevokeTokensRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\BulkRevokeTokens200Response**](../Model/BulkRevokeTokens200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `generateAWidgetToken()`

```php
generateAWidgetToken($generate_a_widget_token_request): \IPlayGamesApiClient\Model\GenerateAWidgetToken201Response
```

Generate a widget token

Generate a new widget token for embedding. Requires domain_token for authentication.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$generate_a_widget_token_request = new \IPlayGamesApiClient\Model\GenerateAWidgetTokenRequest(); // \IPlayGamesApiClient\Model\GenerateAWidgetTokenRequest

try {
    $result = $apiInstance->generateAWidgetToken($generate_a_widget_token_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->generateAWidgetToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **generate_a_widget_token_request** | [**\IPlayGamesApiClient\Model\GenerateAWidgetTokenRequest**](../Model/GenerateAWidgetTokenRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\GenerateAWidgetToken201Response**](../Model/GenerateAWidgetToken201Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDomainDetails()`

```php
getDomainDetails($id): \IPlayGamesApiClient\Model\GetDomainDetails200Response
```

Get domain details

Get details of a specific registered domain

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The domain ID.

try {
    $result = $apiInstance->getDomainDetails($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->getDomainDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The domain ID. | |

### Return type

[**\IPlayGamesApiClient\Model\GetDomainDetails200Response**](../Model/GetDomainDetails200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTokenDetails()`

```php
getTokenDetails($id): \IPlayGamesApiClient\Model\GetTokenDetails200Response
```

Get token details

Get details of a specific widget token

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The token ID.

try {
    $result = $apiInstance->getTokenDetails($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->getTokenDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The token ID. | |

### Return type

[**\IPlayGamesApiClient\Model\GetTokenDetails200Response**](../Model/GetTokenDetails200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listRegisteredDomains()`

```php
listRegisteredDomains(): \IPlayGamesApiClient\Model\ListRegisteredDomains200Response
```

List registered domains

Get all registered widget domains for the authenticated operator

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listRegisteredDomains();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->listRegisteredDomains: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\IPlayGamesApiClient\Model\ListRegisteredDomains200Response**](../Model/ListRegisteredDomains200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listWidgetTokens()`

```php
listWidgetTokens($domain_id, $active): \IPlayGamesApiClient\Model\ListWidgetTokens200Response
```

List widget tokens

Get all widget tokens for the authenticated operator

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_id = 1; // int | optional Filter by domain ID.
$active = true; // bool | optional Filter by active status.

try {
    $result = $apiInstance->listWidgetTokens($domain_id, $active);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->listWidgetTokens: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_id** | **int**| optional Filter by domain ID. | [optional] |
| **active** | **bool**| optional Filter by active status. | [optional] |

### Return type

[**\IPlayGamesApiClient\Model\ListWidgetTokens200Response**](../Model/ListWidgetTokens200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `regenerateDomainToken()`

```php
regenerateDomainToken($id): \IPlayGamesApiClient\Model\RegenerateDomainToken200Response
```

Regenerate domain token

Generate a new domain_token (invalidates all existing widget tokens)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The domain ID.

try {
    $result = $apiInstance->regenerateDomainToken($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->regenerateDomainToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The domain ID. | |

### Return type

[**\IPlayGamesApiClient\Model\RegenerateDomainToken200Response**](../Model/RegenerateDomainToken200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `registerANewDomain()`

```php
registerANewDomain($register_a_new_domain_request): \IPlayGamesApiClient\Model\RegisterANewDomain201Response
```

Register a new domain

Register a domain that can embed widgets. Returns a domain_token used to generate widget tokens.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$register_a_new_domain_request = new \IPlayGamesApiClient\Model\RegisterANewDomainRequest(); // \IPlayGamesApiClient\Model\RegisterANewDomainRequest

try {
    $result = $apiInstance->registerANewDomain($register_a_new_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->registerANewDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **register_a_new_domain_request** | [**\IPlayGamesApiClient\Model\RegisterANewDomainRequest**](../Model/RegisterANewDomainRequest.md)|  | |

### Return type

[**\IPlayGamesApiClient\Model\RegisterANewDomain201Response**](../Model/RegisterANewDomain201Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeADomain()`

```php
removeADomain($id): \IPlayGamesApiClient\Model\RemoveADomain200Response
```

Remove a domain

Remove a registered domain and revoke all its tokens

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The domain ID.

try {
    $result = $apiInstance->removeADomain($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->removeADomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The domain ID. | |

### Return type

[**\IPlayGamesApiClient\Model\RemoveADomain200Response**](../Model/RemoveADomain200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeAToken()`

```php
revokeAToken($id): \IPlayGamesApiClient\Model\RevokeAToken200Response
```

Revoke a token

Revoke a widget token (cannot be undone)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The token ID.

try {
    $result = $apiInstance->revokeAToken($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->revokeAToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The token ID. | |

### Return type

[**\IPlayGamesApiClient\Model\RevokeAToken200Response**](../Model/RevokeAToken200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainSettings()`

```php
updateDomainSettings($id, $update_domain_settings_request): \IPlayGamesApiClient\Model\UpdateDomainSettings200Response
```

Update domain settings

Update a registered domain's settings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\WidgetManagementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 1; // int | The domain ID.
$update_domain_settings_request = new \IPlayGamesApiClient\Model\UpdateDomainSettingsRequest(); // \IPlayGamesApiClient\Model\UpdateDomainSettingsRequest

try {
    $result = $apiInstance->updateDomainSettings($id, $update_domain_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WidgetManagementApi->updateDomainSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The domain ID. | |
| **update_domain_settings_request** | [**\IPlayGamesApiClient\Model\UpdateDomainSettingsRequest**](../Model/UpdateDomainSettingsRequest.md)|  | [optional] |

### Return type

[**\IPlayGamesApiClient\Model\UpdateDomainSettings200Response**](../Model/UpdateDomainSettings200Response.md)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
