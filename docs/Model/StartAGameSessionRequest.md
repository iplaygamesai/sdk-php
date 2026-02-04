# # StartAGameSessionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**game_id** | **int** | The ID of the game to start. |
**player_id** | **string** | The player&#39;s ID in your system. |
**currency** | **string** | Three-letter currency code (ISO 4217). |
**ip_address** | **string** | The player&#39;s IP address. |
**country_code** | **string** | Two-letter country code (ISO 3166-1 alpha-2). |
**return_url** | **string** | optional URL to redirect the player after game ends. | [optional]
**locale** | **string** | optional Player&#39;s language preference (ISO 639-1). | [optional]
**provider** | **string** | optional Provider slug to use for this session. Requires can_override_provider enabled. | [optional]
**freespin_id** | **string** | optional Free spin bonus ID. | [optional]
**freespin_count** | **int** | optional Number of free spins. | [optional]
**freespin_bet_amount** | [**Numeric**](Numeric.md) | optional Bet amount per free spin. | [optional]
**expire_days** | **int** | optional Free spin expiration in days (1-30). | [optional]
**device** | **string** | optional Device type (desktop, mobile). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
