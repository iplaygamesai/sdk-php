# # CreateAStandaloneFreespinRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**game_id** | **int** | The internal game ID. |
**player_id** | **string** | The player&#39;s ID in your system. |
**currency** | **string** | Three-letter currency code (ISO 4217). |
**freespin_id** | **string** | Your unique identifier for this freespin campaign. |
**freespin_count** | **int** | Number of free spins to award (1-1000). |
**freespin_bet_amount** | [**Numeric**](Numeric.md) | optional Bet amount per free spin (0.01-1000). | [optional]
**expire_days** | **int** | optional Expiration in days, default 7, max 30. | [optional]
**provider** | **string** | optional Specific provider slug to use. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
