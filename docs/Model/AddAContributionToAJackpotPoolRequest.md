# # AddAContributionToAJackpotPoolRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**player_id** | **string** | Must not be greater than 100 characters. |
**currency** | **string** | Must be 3 characters. |
**amount** | **float** | Must be at least 0.01. Must not be greater than 10000000. |
**type** | **string** | Max 10 million per contribution. |
**transaction_id** | **string** | Must not be greater than 255 characters. |
**game_id** | **int** | The &lt;code&gt;id&lt;/code&gt; of an existing record in the games table. | [optional]
**external_game_id** | **string** | Must not be greater than 100 characters. | [optional]
**game_session_id** | **int** | The &lt;code&gt;id&lt;/code&gt; of an existing record in the game_sessions table. | [optional]
**metadata** | **object** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
