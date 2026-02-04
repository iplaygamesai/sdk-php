# IPlayGamesApiClient

Universal API for casino operators to access games from multiple providers through a single integration.


## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/IPlayGamesApiClient/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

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

## API Endpoints

All URIs are relative to *https://api.iplaygames.ai*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*EndpointsApi* | [**addAContributionToAJackpotPool**](docs/Api/EndpointsApi.md#addacontributiontoajackpotpool) | **POST** /api/v1/jackpot/contribute | Add a contribution to a jackpot pool
*EndpointsApi* | [**addGamesToAJackpotPoolType**](docs/Api/EndpointsApi.md#addgamestoajackpotpooltype) | **POST** /api/v1/jackpot/games | Add games to a jackpot pool type
*EndpointsApi* | [**bulkCreateExternalGamesFromJSONArray**](docs/Api/EndpointsApi.md#bulkcreateexternalgamesfromjsonarray) | **POST** /api/v1/external-games/bulk | Bulk create external games from JSON array
*EndpointsApi* | [**bulkDeleteExternalGamesByIDs**](docs/Api/EndpointsApi.md#bulkdeleteexternalgamesbyids) | **DELETE** /api/v1/external-games/bulk | Bulk delete external games by IDs
*EndpointsApi* | [**configureJackpotSettingsForTheOperator**](docs/Api/EndpointsApi.md#configurejackpotsettingsfortheoperator) | **POST** /api/v1/jackpot/configure | Configure jackpot settings for the operator
*EndpointsApi* | [**configureLiveModeSettingsForAPool**](docs/Api/EndpointsApi.md#configurelivemodesettingsforapool) | **PUT** /api/v1/jackpot/pools/{poolId}/live-mode | Configure live mode settings for a pool
*EndpointsApi* | [**createANewPromotion**](docs/Api/EndpointsApi.md#createanewpromotion) | **POST** /api/v1/promotions | Create a new promotion
*EndpointsApi* | [**createASingleExternalGame**](docs/Api/EndpointsApi.md#createasingleexternalgame) | **POST** /api/v1/external-games | Create a single external game
*EndpointsApi* | [**createATargetedPlayerConfiguration**](docs/Api/EndpointsApi.md#createatargetedplayerconfiguration) | **POST** /api/v1/jackpot/targeted-players | Create a targeted player configuration
*EndpointsApi* | [**deactivateATargetedPlayerConfiguration**](docs/Api/EndpointsApi.md#deactivateatargetedplayerconfiguration) | **DELETE** /api/v1/jackpot/targeted-players/{targetedPlayerId} | Deactivate a targeted player configuration
*EndpointsApi* | [**deleteAPromotion**](docs/Api/EndpointsApi.md#deleteapromotion) | **DELETE** /api/v1/promotions/{id} | Delete a promotion
*EndpointsApi* | [**deleteAnExternalGame**](docs/Api/EndpointsApi.md#deleteanexternalgame) | **DELETE** /api/v1/external-games/{id} | Delete an external game
*EndpointsApi* | [**getASingleExternalGame**](docs/Api/EndpointsApi.md#getasingleexternalgame) | **GET** /api/v1/external-games/{id} | Get a single external game
*EndpointsApi* | [**getASpecificPromotion**](docs/Api/EndpointsApi.md#getaspecificpromotion) | **GET** /api/v1/promotions/{id} | Get a specific promotion
*EndpointsApi* | [**getApiV1Producers**](docs/Api/EndpointsApi.md#getapiv1producers) | **GET** /api/v1/producers | 
*EndpointsApi* | [**getApiV1ProducersId**](docs/Api/EndpointsApi.md#getapiv1producersid) | **GET** /api/v1/producers/{id} | 
*EndpointsApi* | [**getApiV1TransactionExportsExportIdDownload**](docs/Api/EndpointsApi.md#getapiv1transactionexportsexportiddownload) | **GET** /api/v1/transaction-exports/{export_id}/download | 
*EndpointsApi* | [**getCurrentConfigurationWithGames**](docs/Api/EndpointsApi.md#getcurrentconfigurationwithgames) | **GET** /api/v1/jackpot/configuration | Get current configuration with games
*EndpointsApi* | [**getGamesForAPoolTypeOrAllPoolTypes**](docs/Api/EndpointsApi.md#getgamesforapooltypeorallpooltypes) | **GET** /api/v1/jackpot/games | Get games for a pool type or all pool types
*EndpointsApi* | [**getLeaderboardForAPromotion**](docs/Api/EndpointsApi.md#getleaderboardforapromotion) | **GET** /api/v1/promotions/{id}/leaderboard | Get leaderboard for a promotion
*EndpointsApi* | [**getPlayerContributionHistory**](docs/Api/EndpointsApi.md#getplayercontributionhistory) | **GET** /api/v1/jackpot/contributions | Get player contribution history
*EndpointsApi* | [**getPoolDetails**](docs/Api/EndpointsApi.md#getpooldetails) | **GET** /api/v1/jackpot/pools/{poolId} | Get pool details
*EndpointsApi* | [**getPoolWinners**](docs/Api/EndpointsApi.md#getpoolwinners) | **GET** /api/v1/jackpot/pools/{poolId}/winners | Get pool winners
*EndpointsApi* | [**getTargetedPlayerDetails**](docs/Api/EndpointsApi.md#gettargetedplayerdetails) | **GET** /api/v1/jackpot/targeted-players/{targetedPlayerId} | Get targeted player details
*EndpointsApi* | [**getUniqueProducerNamesForFiltering**](docs/Api/EndpointsApi.md#getuniqueproducernamesforfiltering) | **GET** /api/v1/external-games/producers | Get unique producer names for filtering
*EndpointsApi* | [**getWinnersForAPromotion**](docs/Api/EndpointsApi.md#getwinnersforapromotion) | **GET** /api/v1/promotions/{id}/winners | Get winners for a promotion
*EndpointsApi* | [**importExternalGamesFromCSVFile**](docs/Api/EndpointsApi.md#importexternalgamesfromcsvfile) | **POST** /api/v1/external-games/import/csv | Import external games from CSV file
*EndpointsApi* | [**importExternalGamesFromJSONPaste**](docs/Api/EndpointsApi.md#importexternalgamesfromjsonpaste) | **POST** /api/v1/external-games/import/json | Import external games from JSON paste
*EndpointsApi* | [**listExternalGamesForOperator**](docs/Api/EndpointsApi.md#listexternalgamesforoperator) | **GET** /api/v1/external-games | List external games for operator
*EndpointsApi* | [**listOperatorsJackpotPools**](docs/Api/EndpointsApi.md#listoperatorsjackpotpools) | **GET** /api/v1/jackpot/pools | List operator&#39;s jackpot pools
*EndpointsApi* | [**listPromotionsForTheOperator**](docs/Api/EndpointsApi.md#listpromotionsfortheoperator) | **GET** /api/v1/promotions | List promotions for the operator
*EndpointsApi* | [**listTargetedPlayersForOperator**](docs/Api/EndpointsApi.md#listtargetedplayersforoperator) | **GET** /api/v1/jackpot/targeted-players | List targeted players for operator
*EndpointsApi* | [**manageGamesForAPromotion**](docs/Api/EndpointsApi.md#managegamesforapromotion) | **POST** /api/v1/promotions/{id}/games | Manage games for a promotion
*EndpointsApi* | [**manuallyDistributePrizesForAPeriod**](docs/Api/EndpointsApi.md#manuallydistributeprizesforaperiod) | **POST** /api/v1/promotions/{id}/periods/{periodId}/distribute | Manually distribute prizes for a period
*EndpointsApi* | [**manuallyTriggerPoolRelease**](docs/Api/EndpointsApi.md#manuallytriggerpoolrelease) | **POST** /api/v1/jackpot/pools/{poolId}/release | Manually trigger pool release
*EndpointsApi* | [**optInOperatorToAPlatformnetworkPromotion**](docs/Api/EndpointsApi.md#optinoperatortoaplatformnetworkpromotion) | **POST** /api/v1/promotions/{id}/opt-in | Opt-in operator to a platform/network promotion
*EndpointsApi* | [**optOutOperatorFromAPlatformnetworkPromotion**](docs/Api/EndpointsApi.md#optoutoperatorfromaplatformnetworkpromotion) | **POST** /api/v1/promotions/{id}/opt-out | Opt-out operator from a platform/network promotion
*EndpointsApi* | [**postApiV1GameTransactionsExport**](docs/Api/EndpointsApi.md#postapiv1gametransactionsexport) | **POST** /api/v1/game-transactions/export | 
*EndpointsApi* | [**removeGamesFromAJackpotPoolType**](docs/Api/EndpointsApi.md#removegamesfromajackpotpooltype) | **DELETE** /api/v1/jackpot/games | Remove games from a jackpot pool type
*EndpointsApi* | [**setGrandPrizeExpirationDate**](docs/Api/EndpointsApi.md#setgrandprizeexpirationdate) | **PUT** /api/v1/jackpot/pools/{poolId}/expiration | Set grand prize expiration date
*EndpointsApi* | [**updateAPromotion**](docs/Api/EndpointsApi.md#updateapromotion) | **PUT** /api/v1/promotions/{id} | Update a promotion
*EndpointsApi* | [**updateAnExternalGame**](docs/Api/EndpointsApi.md#updateanexternalgame) | **PUT** /api/v1/external-games/{id} | Update an external game
*FreespinsApi* | [**cancelAStandaloneFreespin**](docs/Api/FreespinsApi.md#cancelastandalonefreespin) | **POST** /api/v1/freespins/{freespin_id}/cancel | Cancel a standalone freespin
*FreespinsApi* | [**createAStandaloneFreespin**](docs/Api/FreespinsApi.md#createastandalonefreespin) | **POST** /api/v1/freespins | Create a standalone freespin
*GameSessionsApi* | [**endAGameSession**](docs/Api/GameSessionsApi.md#endagamesession) | **POST** /api/v1/game-sessions/{session_id}/end | End a game session
*GameSessionsApi* | [**getSessionStatus**](docs/Api/GameSessionsApi.md#getsessionstatus) | **GET** /api/v1/game-sessions/{session_id}/status | Get session status
*GameSessionsApi* | [**startAGameSession**](docs/Api/GameSessionsApi.md#startagamesession) | **POST** /api/v1/game-sessions/start | Start a game session
*GameTransactionsApi* | [**getTransactionDetails**](docs/Api/GameTransactionsApi.md#gettransactiondetails) | **GET** /api/v1/game-transactions/{id} | Get transaction details
*GameTransactionsApi* | [**getTransactionHistory**](docs/Api/GameTransactionsApi.md#gettransactionhistory) | **GET** /api/v1/game-transactions | Get transaction history
*GamesApi* | [**getApiV1GamesId**](docs/Api/GamesApi.md#getapiv1gamesid) | **GET** /api/v1/games/{id} | 
*GamesApi* | [**listGames**](docs/Api/GamesApi.md#listgames) | **GET** /api/v1/games | List games
*MultiSessionsApi* | [**endMultiSession**](docs/Api/MultiSessionsApi.md#endmultisession) | **POST** /api/v1/multi-sessions/{token}/end | End multi-session
*MultiSessionsApi* | [**getMultiSessionStatus**](docs/Api/MultiSessionsApi.md#getmultisessionstatus) | **GET** /api/v1/multi-sessions/{token}/status | Get multi-session status
*MultiSessionsApi* | [**startAMultiSession**](docs/Api/MultiSessionsApi.md#startamultisession) | **POST** /api/v1/multi-sessions/start | Start a multi-session
*WidgetManagementApi* | [**bulkRevokeTokens**](docs/Api/WidgetManagementApi.md#bulkrevoketokens) | **POST** /api/v1/widget/tokens/bulk-revoke | Bulk revoke tokens
*WidgetManagementApi* | [**generateAWidgetToken**](docs/Api/WidgetManagementApi.md#generateawidgettoken) | **POST** /api/v1/widget/tokens | Generate a widget token
*WidgetManagementApi* | [**getDomainDetails**](docs/Api/WidgetManagementApi.md#getdomaindetails) | **GET** /api/v1/widget/domains/{id} | Get domain details
*WidgetManagementApi* | [**getTokenDetails**](docs/Api/WidgetManagementApi.md#gettokendetails) | **GET** /api/v1/widget/tokens/{id} | Get token details
*WidgetManagementApi* | [**listRegisteredDomains**](docs/Api/WidgetManagementApi.md#listregistereddomains) | **GET** /api/v1/widget/domains | List registered domains
*WidgetManagementApi* | [**listWidgetTokens**](docs/Api/WidgetManagementApi.md#listwidgettokens) | **GET** /api/v1/widget/tokens | List widget tokens
*WidgetManagementApi* | [**regenerateDomainToken**](docs/Api/WidgetManagementApi.md#regeneratedomaintoken) | **POST** /api/v1/widget/domains/{id}/regenerate-token | Regenerate domain token
*WidgetManagementApi* | [**registerANewDomain**](docs/Api/WidgetManagementApi.md#registeranewdomain) | **POST** /api/v1/widget/domains | Register a new domain
*WidgetManagementApi* | [**removeADomain**](docs/Api/WidgetManagementApi.md#removeadomain) | **DELETE** /api/v1/widget/domains/{id} | Remove a domain
*WidgetManagementApi* | [**revokeAToken**](docs/Api/WidgetManagementApi.md#revokeatoken) | **DELETE** /api/v1/widget/tokens/{id} | Revoke a token
*WidgetManagementApi* | [**updateDomainSettings**](docs/Api/WidgetManagementApi.md#updatedomainsettings) | **PUT** /api/v1/widget/domains/{id} | Update domain settings

## Models

- [AddAContributionToAJackpotPoolRequest](docs/Model/AddAContributionToAJackpotPoolRequest.md)
- [AddGamesToAJackpotPoolTypeRequest](docs/Model/AddGamesToAJackpotPoolTypeRequest.md)
- [BulkCreateExternalGamesFromJSONArrayRequest](docs/Model/BulkCreateExternalGamesFromJSONArrayRequest.md)
- [BulkDeleteExternalGamesByIDsRequest](docs/Model/BulkDeleteExternalGamesByIDsRequest.md)
- [BulkRevokeTokens200Response](docs/Model/BulkRevokeTokens200Response.md)
- [BulkRevokeTokensRequest](docs/Model/BulkRevokeTokensRequest.md)
- [CancelAStandaloneFreespin200Response](docs/Model/CancelAStandaloneFreespin200Response.md)
- [CancelAStandaloneFreespin200ResponseData](docs/Model/CancelAStandaloneFreespin200ResponseData.md)
- [CancelAStandaloneFreespin401Response](docs/Model/CancelAStandaloneFreespin401Response.md)
- [CancelAStandaloneFreespin404Response](docs/Model/CancelAStandaloneFreespin404Response.md)
- [CancelAStandaloneFreespin409Response](docs/Model/CancelAStandaloneFreespin409Response.md)
- [CancelAStandaloneFreespin500Response](docs/Model/CancelAStandaloneFreespin500Response.md)
- [CancelAStandaloneFreespinRequest](docs/Model/CancelAStandaloneFreespinRequest.md)
- [ConfigureJackpotSettingsForTheOperatorRequest](docs/Model/ConfigureJackpotSettingsForTheOperatorRequest.md)
- [ConfigureJackpotSettingsForTheOperatorRequestPrizeTiersInner](docs/Model/ConfigureJackpotSettingsForTheOperatorRequestPrizeTiersInner.md)
- [ConfigureLiveModeSettingsForAPoolRequest](docs/Model/ConfigureLiveModeSettingsForAPoolRequest.md)
- [CreateANewPromotionRequest](docs/Model/CreateANewPromotionRequest.md)
- [CreateASingleExternalGameRequest](docs/Model/CreateASingleExternalGameRequest.md)
- [CreateAStandaloneFreespin201Response](docs/Model/CreateAStandaloneFreespin201Response.md)
- [CreateAStandaloneFreespin201ResponseData](docs/Model/CreateAStandaloneFreespin201ResponseData.md)
- [CreateAStandaloneFreespin400Response](docs/Model/CreateAStandaloneFreespin400Response.md)
- [CreateAStandaloneFreespin403Response](docs/Model/CreateAStandaloneFreespin403Response.md)
- [CreateAStandaloneFreespin404Response](docs/Model/CreateAStandaloneFreespin404Response.md)
- [CreateAStandaloneFreespin409Response](docs/Model/CreateAStandaloneFreespin409Response.md)
- [CreateAStandaloneFreespin503Response](docs/Model/CreateAStandaloneFreespin503Response.md)
- [CreateAStandaloneFreespinRequest](docs/Model/CreateAStandaloneFreespinRequest.md)
- [CreateATargetedPlayerConfigurationRequest](docs/Model/CreateATargetedPlayerConfigurationRequest.md)
- [EndAGameSession200Response](docs/Model/EndAGameSession200Response.md)
- [EndMultiSession200Response](docs/Model/EndMultiSession200Response.md)
- [GenerateAWidgetToken201Response](docs/Model/GenerateAWidgetToken201Response.md)
- [GenerateAWidgetToken201ResponseData](docs/Model/GenerateAWidgetToken201ResponseData.md)
- [GenerateAWidgetToken400Response](docs/Model/GenerateAWidgetToken400Response.md)
- [GenerateAWidgetToken401Response](docs/Model/GenerateAWidgetToken401Response.md)
- [GenerateAWidgetTokenRequest](docs/Model/GenerateAWidgetTokenRequest.md)
- [GetApiV1Producers401Response](docs/Model/GetApiV1Producers401Response.md)
- [GetApiV1TransactionExportsExportIdDownload500Response](docs/Model/GetApiV1TransactionExportsExportIdDownload500Response.md)
- [GetDomainDetails200Response](docs/Model/GetDomainDetails200Response.md)
- [GetDomainDetails200ResponseData](docs/Model/GetDomainDetails200ResponseData.md)
- [GetGamesForAPoolTypeOrAllPoolTypesRequest](docs/Model/GetGamesForAPoolTypeOrAllPoolTypesRequest.md)
- [GetMultiSessionStatus200Response](docs/Model/GetMultiSessionStatus200Response.md)
- [GetMultiSessionStatus200ResponseData](docs/Model/GetMultiSessionStatus200ResponseData.md)
- [GetMultiSessionStatus200ResponseDataGamesInner](docs/Model/GetMultiSessionStatus200ResponseDataGamesInner.md)
- [GetMultiSessionStatus404Response](docs/Model/GetMultiSessionStatus404Response.md)
- [GetPlayerContributionHistoryRequest](docs/Model/GetPlayerContributionHistoryRequest.md)
- [GetSessionStatus200Response](docs/Model/GetSessionStatus200Response.md)
- [GetSessionStatus200ResponseData](docs/Model/GetSessionStatus200ResponseData.md)
- [GetSessionStatus200ResponseDataGame](docs/Model/GetSessionStatus200ResponseDataGame.md)
- [GetSessionStatus404Response](docs/Model/GetSessionStatus404Response.md)
- [GetTokenDetails200Response](docs/Model/GetTokenDetails200Response.md)
- [GetTokenDetails200ResponseData](docs/Model/GetTokenDetails200ResponseData.md)
- [GetTransactionDetails404Response](docs/Model/GetTransactionDetails404Response.md)
- [GetTransactionHistory200Response](docs/Model/GetTransactionHistory200Response.md)
- [GetTransactionHistory200ResponseDataInner](docs/Model/GetTransactionHistory200ResponseDataInner.md)
- [GetTransactionHistory200ResponseMeta](docs/Model/GetTransactionHistory200ResponseMeta.md)
- [GetTransactionHistory200ResponseMetaSummary](docs/Model/GetTransactionHistory200ResponseMetaSummary.md)
- [ImportExternalGamesFromJSONPasteRequest](docs/Model/ImportExternalGamesFromJSONPasteRequest.md)
- [ImportExternalGamesFromJSONPasteRequestGamesInner](docs/Model/ImportExternalGamesFromJSONPasteRequestGamesInner.md)
- [ListExternalGamesForOperatorRequest](docs/Model/ListExternalGamesForOperatorRequest.md)
- [ListGames200Response](docs/Model/ListGames200Response.md)
- [ListGames200ResponseDataInner](docs/Model/ListGames200ResponseDataInner.md)
- [ListGames200ResponseMeta](docs/Model/ListGames200ResponseMeta.md)
- [ListGamesRequest](docs/Model/ListGamesRequest.md)
- [ListOperatorsJackpotPoolsRequest](docs/Model/ListOperatorsJackpotPoolsRequest.md)
- [ListRegisteredDomains200Response](docs/Model/ListRegisteredDomains200Response.md)
- [ListRegisteredDomains200ResponseDataInner](docs/Model/ListRegisteredDomains200ResponseDataInner.md)
- [ListTargetedPlayersForOperatorRequest](docs/Model/ListTargetedPlayersForOperatorRequest.md)
- [ListWidgetTokens200Response](docs/Model/ListWidgetTokens200Response.md)
- [ListWidgetTokens200ResponseDataInner](docs/Model/ListWidgetTokens200ResponseDataInner.md)
- [ManageGamesForAPromotionRequest](docs/Model/ManageGamesForAPromotionRequest.md)
- [PostApiV1GameTransactionsExportRequest](docs/Model/PostApiV1GameTransactionsExportRequest.md)
- [RegenerateDomainToken200Response](docs/Model/RegenerateDomainToken200Response.md)
- [RegenerateDomainToken200ResponseData](docs/Model/RegenerateDomainToken200ResponseData.md)
- [RegisterANewDomain201Response](docs/Model/RegisterANewDomain201Response.md)
- [RegisterANewDomain201ResponseData](docs/Model/RegisterANewDomain201ResponseData.md)
- [RegisterANewDomain422Response](docs/Model/RegisterANewDomain422Response.md)
- [RegisterANewDomainRequest](docs/Model/RegisterANewDomainRequest.md)
- [RemoveADomain200Response](docs/Model/RemoveADomain200Response.md)
- [RemoveGamesFromAJackpotPoolTypeRequest](docs/Model/RemoveGamesFromAJackpotPoolTypeRequest.md)
- [RevokeAToken200Response](docs/Model/RevokeAToken200Response.md)
- [SetGrandPrizeExpirationDateRequest](docs/Model/SetGrandPrizeExpirationDateRequest.md)
- [StartAGameSession201Response](docs/Model/StartAGameSession201Response.md)
- [StartAGameSession201ResponseData](docs/Model/StartAGameSession201ResponseData.md)
- [StartAGameSession400Response](docs/Model/StartAGameSession400Response.md)
- [StartAGameSession503Response](docs/Model/StartAGameSession503Response.md)
- [StartAGameSessionRequest](docs/Model/StartAGameSessionRequest.md)
- [StartAMultiSession201Response](docs/Model/StartAMultiSession201Response.md)
- [StartAMultiSession201ResponseData](docs/Model/StartAMultiSession201ResponseData.md)
- [StartAMultiSession201ResponseDataGamesInner](docs/Model/StartAMultiSession201ResponseDataGamesInner.md)
- [StartAMultiSession400Response](docs/Model/StartAMultiSession400Response.md)
- [StartAMultiSessionRequest](docs/Model/StartAMultiSessionRequest.md)
- [UpdateAPromotionRequest](docs/Model/UpdateAPromotionRequest.md)
- [UpdateAnExternalGameRequest](docs/Model/UpdateAnExternalGameRequest.md)
- [UpdateDomainSettings200Response](docs/Model/UpdateDomainSettings200Response.md)
- [UpdateDomainSettings200ResponseData](docs/Model/UpdateDomainSettings200ResponseData.md)
- [UpdateDomainSettingsRequest](docs/Model/UpdateDomainSettingsRequest.md)

## Authorization

Authentication schemes defined for the API:
### default

- **Type**: Bearer authentication

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author



## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `1.0.0`
    - Generator version: `7.19.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
# sdk-php
