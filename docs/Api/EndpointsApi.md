# IPlayGamesApiClient\EndpointsApi



All URIs are relative to https://api.iplaygames.ai, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addAContributionToAJackpotPool()**](EndpointsApi.md#addAContributionToAJackpotPool) | **POST** /api/v1/jackpot/contribute | Add a contribution to a jackpot pool |
| [**addGamesToAJackpotPoolType()**](EndpointsApi.md#addGamesToAJackpotPoolType) | **POST** /api/v1/jackpot/games | Add games to a jackpot pool type |
| [**bulkCreateExternalGamesFromJSONArray()**](EndpointsApi.md#bulkCreateExternalGamesFromJSONArray) | **POST** /api/v1/external-games/bulk | Bulk create external games from JSON array |
| [**bulkDeleteExternalGamesByIDs()**](EndpointsApi.md#bulkDeleteExternalGamesByIDs) | **DELETE** /api/v1/external-games/bulk | Bulk delete external games by IDs |
| [**configureJackpotSettingsForTheOperator()**](EndpointsApi.md#configureJackpotSettingsForTheOperator) | **POST** /api/v1/jackpot/configure | Configure jackpot settings for the operator |
| [**configureLiveModeSettingsForAPool()**](EndpointsApi.md#configureLiveModeSettingsForAPool) | **PUT** /api/v1/jackpot/pools/{poolId}/live-mode | Configure live mode settings for a pool |
| [**createANewPromotion()**](EndpointsApi.md#createANewPromotion) | **POST** /api/v1/promotions | Create a new promotion |
| [**createASingleExternalGame()**](EndpointsApi.md#createASingleExternalGame) | **POST** /api/v1/external-games | Create a single external game |
| [**createATargetedPlayerConfiguration()**](EndpointsApi.md#createATargetedPlayerConfiguration) | **POST** /api/v1/jackpot/targeted-players | Create a targeted player configuration |
| [**deactivateATargetedPlayerConfiguration()**](EndpointsApi.md#deactivateATargetedPlayerConfiguration) | **DELETE** /api/v1/jackpot/targeted-players/{targetedPlayerId} | Deactivate a targeted player configuration |
| [**deleteAPromotion()**](EndpointsApi.md#deleteAPromotion) | **DELETE** /api/v1/promotions/{id} | Delete a promotion |
| [**deleteAnExternalGame()**](EndpointsApi.md#deleteAnExternalGame) | **DELETE** /api/v1/external-games/{id} | Delete an external game |
| [**getASingleExternalGame()**](EndpointsApi.md#getASingleExternalGame) | **GET** /api/v1/external-games/{id} | Get a single external game |
| [**getASpecificPromotion()**](EndpointsApi.md#getASpecificPromotion) | **GET** /api/v1/promotions/{id} | Get a specific promotion |
| [**getApiV1Producers()**](EndpointsApi.md#getApiV1Producers) | **GET** /api/v1/producers |  |
| [**getApiV1ProducersId()**](EndpointsApi.md#getApiV1ProducersId) | **GET** /api/v1/producers/{id} |  |
| [**getApiV1TransactionExportsExportIdDownload()**](EndpointsApi.md#getApiV1TransactionExportsExportIdDownload) | **GET** /api/v1/transaction-exports/{export_id}/download |  |
| [**getCurrentConfigurationWithGames()**](EndpointsApi.md#getCurrentConfigurationWithGames) | **GET** /api/v1/jackpot/configuration | Get current configuration with games |
| [**getGamesForAPoolTypeOrAllPoolTypes()**](EndpointsApi.md#getGamesForAPoolTypeOrAllPoolTypes) | **GET** /api/v1/jackpot/games | Get games for a pool type or all pool types |
| [**getLeaderboardForAPromotion()**](EndpointsApi.md#getLeaderboardForAPromotion) | **GET** /api/v1/promotions/{id}/leaderboard | Get leaderboard for a promotion |
| [**getPlayerContributionHistory()**](EndpointsApi.md#getPlayerContributionHistory) | **GET** /api/v1/jackpot/contributions | Get player contribution history |
| [**getPoolDetails()**](EndpointsApi.md#getPoolDetails) | **GET** /api/v1/jackpot/pools/{poolId} | Get pool details |
| [**getPoolWinners()**](EndpointsApi.md#getPoolWinners) | **GET** /api/v1/jackpot/pools/{poolId}/winners | Get pool winners |
| [**getTargetedPlayerDetails()**](EndpointsApi.md#getTargetedPlayerDetails) | **GET** /api/v1/jackpot/targeted-players/{targetedPlayerId} | Get targeted player details |
| [**getUniqueProducerNamesForFiltering()**](EndpointsApi.md#getUniqueProducerNamesForFiltering) | **GET** /api/v1/external-games/producers | Get unique producer names for filtering |
| [**getWinnersForAPromotion()**](EndpointsApi.md#getWinnersForAPromotion) | **GET** /api/v1/promotions/{id}/winners | Get winners for a promotion |
| [**importExternalGamesFromCSVFile()**](EndpointsApi.md#importExternalGamesFromCSVFile) | **POST** /api/v1/external-games/import/csv | Import external games from CSV file |
| [**importExternalGamesFromJSONPaste()**](EndpointsApi.md#importExternalGamesFromJSONPaste) | **POST** /api/v1/external-games/import/json | Import external games from JSON paste |
| [**listExternalGamesForOperator()**](EndpointsApi.md#listExternalGamesForOperator) | **GET** /api/v1/external-games | List external games for operator |
| [**listOperatorsJackpotPools()**](EndpointsApi.md#listOperatorsJackpotPools) | **GET** /api/v1/jackpot/pools | List operator&#39;s jackpot pools |
| [**listPromotionsForTheOperator()**](EndpointsApi.md#listPromotionsForTheOperator) | **GET** /api/v1/promotions | List promotions for the operator |
| [**listTargetedPlayersForOperator()**](EndpointsApi.md#listTargetedPlayersForOperator) | **GET** /api/v1/jackpot/targeted-players | List targeted players for operator |
| [**manageGamesForAPromotion()**](EndpointsApi.md#manageGamesForAPromotion) | **POST** /api/v1/promotions/{id}/games | Manage games for a promotion |
| [**manuallyDistributePrizesForAPeriod()**](EndpointsApi.md#manuallyDistributePrizesForAPeriod) | **POST** /api/v1/promotions/{id}/periods/{periodId}/distribute | Manually distribute prizes for a period |
| [**manuallyTriggerPoolRelease()**](EndpointsApi.md#manuallyTriggerPoolRelease) | **POST** /api/v1/jackpot/pools/{poolId}/release | Manually trigger pool release |
| [**optInOperatorToAPlatformnetworkPromotion()**](EndpointsApi.md#optInOperatorToAPlatformnetworkPromotion) | **POST** /api/v1/promotions/{id}/opt-in | Opt-in operator to a platform/network promotion |
| [**optOutOperatorFromAPlatformnetworkPromotion()**](EndpointsApi.md#optOutOperatorFromAPlatformnetworkPromotion) | **POST** /api/v1/promotions/{id}/opt-out | Opt-out operator from a platform/network promotion |
| [**postApiV1GameTransactionsExport()**](EndpointsApi.md#postApiV1GameTransactionsExport) | **POST** /api/v1/game-transactions/export |  |
| [**removeGamesFromAJackpotPoolType()**](EndpointsApi.md#removeGamesFromAJackpotPoolType) | **DELETE** /api/v1/jackpot/games | Remove games from a jackpot pool type |
| [**setGrandPrizeExpirationDate()**](EndpointsApi.md#setGrandPrizeExpirationDate) | **PUT** /api/v1/jackpot/pools/{poolId}/expiration | Set grand prize expiration date |
| [**updateAPromotion()**](EndpointsApi.md#updateAPromotion) | **PUT** /api/v1/promotions/{id} | Update a promotion |
| [**updateAnExternalGame()**](EndpointsApi.md#updateAnExternalGame) | **PUT** /api/v1/external-games/{id} | Update an external game |


## `addAContributionToAJackpotPool()`

```php
addAContributionToAJackpotPool($add_a_contribution_to_a_jackpot_pool_request)
```

Add a contribution to a jackpot pool



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_a_contribution_to_a_jackpot_pool_request = new \IPlayGamesApiClient\Model\AddAContributionToAJackpotPoolRequest(); // \IPlayGamesApiClient\Model\AddAContributionToAJackpotPoolRequest

try {
    $apiInstance->addAContributionToAJackpotPool($add_a_contribution_to_a_jackpot_pool_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->addAContributionToAJackpotPool: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_a_contribution_to_a_jackpot_pool_request** | [**\IPlayGamesApiClient\Model\AddAContributionToAJackpotPoolRequest**](../Model/AddAContributionToAJackpotPoolRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addGamesToAJackpotPoolType()`

```php
addGamesToAJackpotPoolType($add_games_to_a_jackpot_pool_type_request)
```

Add games to a jackpot pool type



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_games_to_a_jackpot_pool_type_request = new \IPlayGamesApiClient\Model\AddGamesToAJackpotPoolTypeRequest(); // \IPlayGamesApiClient\Model\AddGamesToAJackpotPoolTypeRequest

try {
    $apiInstance->addGamesToAJackpotPoolType($add_games_to_a_jackpot_pool_type_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->addGamesToAJackpotPoolType: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_games_to_a_jackpot_pool_type_request** | [**\IPlayGamesApiClient\Model\AddGamesToAJackpotPoolTypeRequest**](../Model/AddGamesToAJackpotPoolTypeRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bulkCreateExternalGamesFromJSONArray()`

```php
bulkCreateExternalGamesFromJSONArray($bulk_create_external_games_from_json_array_request)
```

Bulk create external games from JSON array



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bulk_create_external_games_from_json_array_request = new \IPlayGamesApiClient\Model\BulkCreateExternalGamesFromJSONArrayRequest(); // \IPlayGamesApiClient\Model\BulkCreateExternalGamesFromJSONArrayRequest

try {
    $apiInstance->bulkCreateExternalGamesFromJSONArray($bulk_create_external_games_from_json_array_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->bulkCreateExternalGamesFromJSONArray: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bulk_create_external_games_from_json_array_request** | [**\IPlayGamesApiClient\Model\BulkCreateExternalGamesFromJSONArrayRequest**](../Model/BulkCreateExternalGamesFromJSONArrayRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bulkDeleteExternalGamesByIDs()`

```php
bulkDeleteExternalGamesByIDs($bulk_delete_external_games_by_ids_request)
```

Bulk delete external games by IDs



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bulk_delete_external_games_by_ids_request = new \IPlayGamesApiClient\Model\BulkDeleteExternalGamesByIDsRequest(); // \IPlayGamesApiClient\Model\BulkDeleteExternalGamesByIDsRequest

try {
    $apiInstance->bulkDeleteExternalGamesByIDs($bulk_delete_external_games_by_ids_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->bulkDeleteExternalGamesByIDs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bulk_delete_external_games_by_ids_request** | [**\IPlayGamesApiClient\Model\BulkDeleteExternalGamesByIDsRequest**](../Model/BulkDeleteExternalGamesByIDsRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `configureJackpotSettingsForTheOperator()`

```php
configureJackpotSettingsForTheOperator($configure_jackpot_settings_for_the_operator_request)
```

Configure jackpot settings for the operator



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$configure_jackpot_settings_for_the_operator_request = new \IPlayGamesApiClient\Model\ConfigureJackpotSettingsForTheOperatorRequest(); // \IPlayGamesApiClient\Model\ConfigureJackpotSettingsForTheOperatorRequest

try {
    $apiInstance->configureJackpotSettingsForTheOperator($configure_jackpot_settings_for_the_operator_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->configureJackpotSettingsForTheOperator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **configure_jackpot_settings_for_the_operator_request** | [**\IPlayGamesApiClient\Model\ConfigureJackpotSettingsForTheOperatorRequest**](../Model/ConfigureJackpotSettingsForTheOperatorRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `configureLiveModeSettingsForAPool()`

```php
configureLiveModeSettingsForAPool($pool_id, $configure_live_mode_settings_for_a_pool_request)
```

Configure live mode settings for a pool



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pool_id = architecto; // string | 
$configure_live_mode_settings_for_a_pool_request = new \IPlayGamesApiClient\Model\ConfigureLiveModeSettingsForAPoolRequest(); // \IPlayGamesApiClient\Model\ConfigureLiveModeSettingsForAPoolRequest

try {
    $apiInstance->configureLiveModeSettingsForAPool($pool_id, $configure_live_mode_settings_for_a_pool_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->configureLiveModeSettingsForAPool: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pool_id** | **string**|  | |
| **configure_live_mode_settings_for_a_pool_request** | [**\IPlayGamesApiClient\Model\ConfigureLiveModeSettingsForAPoolRequest**](../Model/ConfigureLiveModeSettingsForAPoolRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createANewPromotion()`

```php
createANewPromotion($create_a_new_promotion_request)
```

Create a new promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_a_new_promotion_request = new \IPlayGamesApiClient\Model\CreateANewPromotionRequest(); // \IPlayGamesApiClient\Model\CreateANewPromotionRequest

try {
    $apiInstance->createANewPromotion($create_a_new_promotion_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->createANewPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_a_new_promotion_request** | [**\IPlayGamesApiClient\Model\CreateANewPromotionRequest**](../Model/CreateANewPromotionRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createASingleExternalGame()`

```php
createASingleExternalGame($create_a_single_external_game_request)
```

Create a single external game



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_a_single_external_game_request = new \IPlayGamesApiClient\Model\CreateASingleExternalGameRequest(); // \IPlayGamesApiClient\Model\CreateASingleExternalGameRequest

try {
    $apiInstance->createASingleExternalGame($create_a_single_external_game_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->createASingleExternalGame: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_a_single_external_game_request** | [**\IPlayGamesApiClient\Model\CreateASingleExternalGameRequest**](../Model/CreateASingleExternalGameRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createATargetedPlayerConfiguration()`

```php
createATargetedPlayerConfiguration($create_a_targeted_player_configuration_request)
```

Create a targeted player configuration



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_a_targeted_player_configuration_request = new \IPlayGamesApiClient\Model\CreateATargetedPlayerConfigurationRequest(); // \IPlayGamesApiClient\Model\CreateATargetedPlayerConfigurationRequest

try {
    $apiInstance->createATargetedPlayerConfiguration($create_a_targeted_player_configuration_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->createATargetedPlayerConfiguration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_a_targeted_player_configuration_request** | [**\IPlayGamesApiClient\Model\CreateATargetedPlayerConfigurationRequest**](../Model/CreateATargetedPlayerConfigurationRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deactivateATargetedPlayerConfiguration()`

```php
deactivateATargetedPlayerConfiguration($targeted_player_id)
```

Deactivate a targeted player configuration



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$targeted_player_id = architecto; // string | 

try {
    $apiInstance->deactivateATargetedPlayerConfiguration($targeted_player_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->deactivateATargetedPlayerConfiguration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **targeted_player_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAPromotion()`

```php
deleteAPromotion($id)
```

Delete a promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->deleteAPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->deleteAPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAnExternalGame()`

```php
deleteAnExternalGame($id)
```

Delete an external game



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the external game.

try {
    $apiInstance->deleteAnExternalGame($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->deleteAnExternalGame: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the external game. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getASingleExternalGame()`

```php
getASingleExternalGame($id)
```

Get a single external game



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the external game.

try {
    $apiInstance->getASingleExternalGame($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getASingleExternalGame: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the external game. | |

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

## `getASpecificPromotion()`

```php
getASpecificPromotion($id)
```

Get a specific promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->getASpecificPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getASpecificPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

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

## `getApiV1Producers()`

```php
getApiV1Producers()
```





### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $apiInstance->getApiV1Producers();
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getApiV1Producers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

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

## `getApiV1ProducersId()`

```php
getApiV1ProducersId($id)
```





### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the producer.

try {
    $apiInstance->getApiV1ProducersId($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getApiV1ProducersId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the producer. | |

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

## `getApiV1TransactionExportsExportIdDownload()`

```php
getApiV1TransactionExportsExportIdDownload($export_id)
```





### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$export_id = 16; // int | The ID of the export.

try {
    $apiInstance->getApiV1TransactionExportsExportIdDownload($export_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getApiV1TransactionExportsExportIdDownload: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **export_id** | **int**| The ID of the export. | |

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

## `getCurrentConfigurationWithGames()`

```php
getCurrentConfigurationWithGames()
```

Get current configuration with games



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $apiInstance->getCurrentConfigurationWithGames();
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getCurrentConfigurationWithGames: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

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

## `getGamesForAPoolTypeOrAllPoolTypes()`

```php
getGamesForAPoolTypeOrAllPoolTypes($get_games_for_a_pool_type_or_all_pool_types_request)
```

Get games for a pool type or all pool types



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_games_for_a_pool_type_or_all_pool_types_request = new \IPlayGamesApiClient\Model\GetGamesForAPoolTypeOrAllPoolTypesRequest(); // \IPlayGamesApiClient\Model\GetGamesForAPoolTypeOrAllPoolTypesRequest

try {
    $apiInstance->getGamesForAPoolTypeOrAllPoolTypes($get_games_for_a_pool_type_or_all_pool_types_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getGamesForAPoolTypeOrAllPoolTypes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_games_for_a_pool_type_or_all_pool_types_request** | [**\IPlayGamesApiClient\Model\GetGamesForAPoolTypeOrAllPoolTypesRequest**](../Model/GetGamesForAPoolTypeOrAllPoolTypesRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLeaderboardForAPromotion()`

```php
getLeaderboardForAPromotion($id)
```

Get leaderboard for a promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->getLeaderboardForAPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getLeaderboardForAPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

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

## `getPlayerContributionHistory()`

```php
getPlayerContributionHistory($get_player_contribution_history_request)
```

Get player contribution history



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_player_contribution_history_request = new \IPlayGamesApiClient\Model\GetPlayerContributionHistoryRequest(); // \IPlayGamesApiClient\Model\GetPlayerContributionHistoryRequest

try {
    $apiInstance->getPlayerContributionHistory($get_player_contribution_history_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getPlayerContributionHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_player_contribution_history_request** | [**\IPlayGamesApiClient\Model\GetPlayerContributionHistoryRequest**](../Model/GetPlayerContributionHistoryRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPoolDetails()`

```php
getPoolDetails($pool_id)
```

Get pool details



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pool_id = architecto; // string | 

try {
    $apiInstance->getPoolDetails($pool_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getPoolDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pool_id** | **string**|  | |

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

## `getPoolWinners()`

```php
getPoolWinners($pool_id)
```

Get pool winners



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pool_id = architecto; // string | 

try {
    $apiInstance->getPoolWinners($pool_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getPoolWinners: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pool_id** | **string**|  | |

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

## `getTargetedPlayerDetails()`

```php
getTargetedPlayerDetails($targeted_player_id)
```

Get targeted player details



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$targeted_player_id = architecto; // string | 

try {
    $apiInstance->getTargetedPlayerDetails($targeted_player_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getTargetedPlayerDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **targeted_player_id** | **string**|  | |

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

## `getUniqueProducerNamesForFiltering()`

```php
getUniqueProducerNamesForFiltering()
```

Get unique producer names for filtering



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $apiInstance->getUniqueProducerNamesForFiltering();
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getUniqueProducerNamesForFiltering: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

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

## `getWinnersForAPromotion()`

```php
getWinnersForAPromotion($id)
```

Get winners for a promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->getWinnersForAPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->getWinnersForAPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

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

## `importExternalGamesFromCSVFile()`

```php
importExternalGamesFromCSVFile($file)
```

Import external games from CSV file



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$file = '/path/to/file.txt'; // \SplFileObject | Must be a file. Must not be greater than 10240 kilobytes.

try {
    $apiInstance->importExternalGamesFromCSVFile($file);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->importExternalGamesFromCSVFile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file** | **\SplFileObject****\SplFileObject**| Must be a file. Must not be greater than 10240 kilobytes. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `importExternalGamesFromJSONPaste()`

```php
importExternalGamesFromJSONPaste($import_external_games_from_json_paste_request)
```

Import external games from JSON paste



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$import_external_games_from_json_paste_request = new \IPlayGamesApiClient\Model\ImportExternalGamesFromJSONPasteRequest(); // \IPlayGamesApiClient\Model\ImportExternalGamesFromJSONPasteRequest

try {
    $apiInstance->importExternalGamesFromJSONPaste($import_external_games_from_json_paste_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->importExternalGamesFromJSONPaste: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **import_external_games_from_json_paste_request** | [**\IPlayGamesApiClient\Model\ImportExternalGamesFromJSONPasteRequest**](../Model/ImportExternalGamesFromJSONPasteRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listExternalGamesForOperator()`

```php
listExternalGamesForOperator($list_external_games_for_operator_request)
```

List external games for operator



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_external_games_for_operator_request = new \IPlayGamesApiClient\Model\ListExternalGamesForOperatorRequest(); // \IPlayGamesApiClient\Model\ListExternalGamesForOperatorRequest

try {
    $apiInstance->listExternalGamesForOperator($list_external_games_for_operator_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->listExternalGamesForOperator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_external_games_for_operator_request** | [**\IPlayGamesApiClient\Model\ListExternalGamesForOperatorRequest**](../Model/ListExternalGamesForOperatorRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOperatorsJackpotPools()`

```php
listOperatorsJackpotPools($list_operators_jackpot_pools_request)
```

List operator's jackpot pools



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_operators_jackpot_pools_request = new \IPlayGamesApiClient\Model\ListOperatorsJackpotPoolsRequest(); // \IPlayGamesApiClient\Model\ListOperatorsJackpotPoolsRequest

try {
    $apiInstance->listOperatorsJackpotPools($list_operators_jackpot_pools_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->listOperatorsJackpotPools: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_operators_jackpot_pools_request** | [**\IPlayGamesApiClient\Model\ListOperatorsJackpotPoolsRequest**](../Model/ListOperatorsJackpotPoolsRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPromotionsForTheOperator()`

```php
listPromotionsForTheOperator()
```

List promotions for the operator



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $apiInstance->listPromotionsForTheOperator();
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->listPromotionsForTheOperator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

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

## `listTargetedPlayersForOperator()`

```php
listTargetedPlayersForOperator($list_targeted_players_for_operator_request)
```

List targeted players for operator



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_targeted_players_for_operator_request = new \IPlayGamesApiClient\Model\ListTargetedPlayersForOperatorRequest(); // \IPlayGamesApiClient\Model\ListTargetedPlayersForOperatorRequest

try {
    $apiInstance->listTargetedPlayersForOperator($list_targeted_players_for_operator_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->listTargetedPlayersForOperator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_targeted_players_for_operator_request** | [**\IPlayGamesApiClient\Model\ListTargetedPlayersForOperatorRequest**](../Model/ListTargetedPlayersForOperatorRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `manageGamesForAPromotion()`

```php
manageGamesForAPromotion($id, $manage_games_for_a_promotion_request)
```

Manage games for a promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.
$manage_games_for_a_promotion_request = new \IPlayGamesApiClient\Model\ManageGamesForAPromotionRequest(); // \IPlayGamesApiClient\Model\ManageGamesForAPromotionRequest

try {
    $apiInstance->manageGamesForAPromotion($id, $manage_games_for_a_promotion_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->manageGamesForAPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |
| **manage_games_for_a_promotion_request** | [**\IPlayGamesApiClient\Model\ManageGamesForAPromotionRequest**](../Model/ManageGamesForAPromotionRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `manuallyDistributePrizesForAPeriod()`

```php
manuallyDistributePrizesForAPeriod($id, $period_id)
```

Manually distribute prizes for a period



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.
$period_id = architecto; // string | 

try {
    $apiInstance->manuallyDistributePrizesForAPeriod($id, $period_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->manuallyDistributePrizesForAPeriod: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |
| **period_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `manuallyTriggerPoolRelease()`

```php
manuallyTriggerPoolRelease($pool_id)
```

Manually trigger pool release



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pool_id = architecto; // string | 

try {
    $apiInstance->manuallyTriggerPoolRelease($pool_id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->manuallyTriggerPoolRelease: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pool_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `optInOperatorToAPlatformnetworkPromotion()`

```php
optInOperatorToAPlatformnetworkPromotion($id)
```

Opt-in operator to a platform/network promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->optInOperatorToAPlatformnetworkPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->optInOperatorToAPlatformnetworkPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `optOutOperatorFromAPlatformnetworkPromotion()`

```php
optOutOperatorFromAPlatformnetworkPromotion($id)
```

Opt-out operator from a platform/network promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.

try {
    $apiInstance->optOutOperatorFromAPlatformnetworkPromotion($id);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->optOutOperatorFromAPlatformnetworkPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postApiV1GameTransactionsExport()`

```php
postApiV1GameTransactionsExport($post_api_v1_game_transactions_export_request)
```





### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_api_v1_game_transactions_export_request = new \IPlayGamesApiClient\Model\PostApiV1GameTransactionsExportRequest(); // \IPlayGamesApiClient\Model\PostApiV1GameTransactionsExportRequest

try {
    $apiInstance->postApiV1GameTransactionsExport($post_api_v1_game_transactions_export_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->postApiV1GameTransactionsExport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_api_v1_game_transactions_export_request** | [**\IPlayGamesApiClient\Model\PostApiV1GameTransactionsExportRequest**](../Model/PostApiV1GameTransactionsExportRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeGamesFromAJackpotPoolType()`

```php
removeGamesFromAJackpotPoolType($remove_games_from_a_jackpot_pool_type_request)
```

Remove games from a jackpot pool type



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$remove_games_from_a_jackpot_pool_type_request = new \IPlayGamesApiClient\Model\RemoveGamesFromAJackpotPoolTypeRequest(); // \IPlayGamesApiClient\Model\RemoveGamesFromAJackpotPoolTypeRequest

try {
    $apiInstance->removeGamesFromAJackpotPoolType($remove_games_from_a_jackpot_pool_type_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->removeGamesFromAJackpotPoolType: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **remove_games_from_a_jackpot_pool_type_request** | [**\IPlayGamesApiClient\Model\RemoveGamesFromAJackpotPoolTypeRequest**](../Model/RemoveGamesFromAJackpotPoolTypeRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setGrandPrizeExpirationDate()`

```php
setGrandPrizeExpirationDate($pool_id, $set_grand_prize_expiration_date_request)
```

Set grand prize expiration date



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pool_id = architecto; // string | 
$set_grand_prize_expiration_date_request = new \IPlayGamesApiClient\Model\SetGrandPrizeExpirationDateRequest(); // \IPlayGamesApiClient\Model\SetGrandPrizeExpirationDateRequest

try {
    $apiInstance->setGrandPrizeExpirationDate($pool_id, $set_grand_prize_expiration_date_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->setGrandPrizeExpirationDate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pool_id** | **string**|  | |
| **set_grand_prize_expiration_date_request** | [**\IPlayGamesApiClient\Model\SetGrandPrizeExpirationDateRequest**](../Model/SetGrandPrizeExpirationDateRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAPromotion()`

```php
updateAPromotion($id, $update_a_promotion_request)
```

Update a promotion



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the promotion.
$update_a_promotion_request = new \IPlayGamesApiClient\Model\UpdateAPromotionRequest(); // \IPlayGamesApiClient\Model\UpdateAPromotionRequest

try {
    $apiInstance->updateAPromotion($id, $update_a_promotion_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->updateAPromotion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the promotion. | |
| **update_a_promotion_request** | [**\IPlayGamesApiClient\Model\UpdateAPromotionRequest**](../Model/UpdateAPromotionRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAnExternalGame()`

```php
updateAnExternalGame($id, $update_an_external_game_request)
```

Update an external game



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: default
$config = IPlayGamesApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new IPlayGamesApiClient\Api\EndpointsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = architecto; // string | The ID of the external game.
$update_an_external_game_request = new \IPlayGamesApiClient\Model\UpdateAnExternalGameRequest(); // \IPlayGamesApiClient\Model\UpdateAnExternalGameRequest

try {
    $apiInstance->updateAnExternalGame($id, $update_an_external_game_request);
} catch (Exception $e) {
    echo 'Exception when calling EndpointsApi->updateAnExternalGame: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the external game. | |
| **update_an_external_game_request** | [**\IPlayGamesApiClient\Model\UpdateAnExternalGameRequest**](../Model/UpdateAnExternalGameRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[default](../../README.md#default)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
