# # CreateANewPromotionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Must not be greater than 255 characters. |
**description** | **string** |  | [optional]
**image_url** | **string** | Must be a valid URL. | [optional]
**terms_and_conditions** | **string** |  | [optional]
**promotion_type** | **string** |  |
**cycle_type** | **string** |  |
**starts_at** | **string** | Must be a valid date. | [optional]
**ends_at** | **string** | Must be a valid date. Must be a date after &lt;code&gt;starts_at&lt;/code&gt;. | [optional]
**timezone** | **string** |  | [optional]
**prize_distribution** | **object** |  | [optional]
**total_prize_pool** | **float** | Must be at least 0. | [optional]
**prize_currency** | **string** | Must be 3 characters. | [optional]
**winner_count** | **int** | Must be at least 1. | [optional]
**entry_config** | **object** |  | [optional]
**game_filter_enabled** | **bool** |  | [optional]
**producer_filter_enabled** | **bool** |  | [optional]
**webhook_enabled** | **bool** |  | [optional]
**is_featured** | **bool** |  | [optional]
**game_ids** | **int[]** | The &lt;code&gt;id&lt;/code&gt; of an existing record in the games table. | [optional]
**producer_ids** | **int[]** | The &lt;code&gt;id&lt;/code&gt; of an existing record in the producers table. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
