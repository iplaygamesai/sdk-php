# # GenerateAWidgetTokenRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_token** | **string** | The domain token from domain registration. |
**pool_types** | **string[]** | optional Allowed jackpot pool types. Default: [\&quot;daily\&quot;,\&quot;weekly\&quot;,\&quot;monthly\&quot;]. | [optional]
**player_id** | **string** | optional Lock token to specific player (anonymous mode if omitted). | [optional]
**currency** | **string** | optional Player&#39;s currency (required if player_id provided). | [optional]
**expires_at** | [**Datetime**](Datetime.md) | optional Token expiration time (null &#x3D; never expires). | [optional]
**configuration** | **object** | optional Additional widget configuration. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
