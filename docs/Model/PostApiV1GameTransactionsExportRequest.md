# # PostApiV1GameTransactionsExportRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**format** | **string** |  |
**from_date** | **string** | Must be a valid date. |
**to_date** | **string** | Must be a valid date. Must be a date after or equal to &lt;code&gt;from_date&lt;/code&gt;. |
**player_id** | **string** |  | [optional]
**game_id** | **int** | The &lt;code&gt;id&lt;/code&gt; of an existing record in the games table. | [optional]
**type** | **string** |  | [optional]
**include_summary** | **bool** |  | [optional]
**async** | **bool** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
