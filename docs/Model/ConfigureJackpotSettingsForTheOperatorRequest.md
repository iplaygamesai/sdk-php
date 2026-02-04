# # ConfigureJackpotSettingsForTheOperatorRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**is_enabled** | **bool** |  | [optional]
**pool_types** | **string[]** |  | [optional]
**casino_cut_percentage** | **float** | Must be at least 0. Must not be greater than 0.9. | [optional]
**winner_count** | **int** | Must be at least 1. Must not be greater than 10000. | [optional]
**distribution_method** | **string** |  | [optional]
**weight_calculation** | **string** |  | [optional]
**prize_tiers** | [**\IPlayGamesApiClient\Model\ConfigureJackpotSettingsForTheOperatorRequestPrizeTiersInner[]**](ConfigureJackpotSettingsForTheOperatorRequestPrizeTiersInner.md) |  | [optional]
**game_filter_enabled** | **bool** |  | [optional]
**webhook_enabled** | **bool** |  | [optional]
**reminder_hours_before** | **int** | Must be at least 1. Must not be greater than 168. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
