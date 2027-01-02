<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * Language-model cost for a call, including model, token usage, and amount.
 */
class ModelCost extends JsonSerializableType
{
    /**
     * @var ?float $seconds Billable duration in seconds for minute-billed realtime models (GPT-Live and Phonic); omitted for token-billed models.
     */
    #[JsonProperty('seconds')]
    public ?float $seconds;

    /**
     * @var ?bool $usageComplete Whether the reported usage is complete. False means the cost reflects missing or partial usage and may understate provider spend. Omitted when the provider integration does not report completeness.
     */
    #[JsonProperty('usageComplete')]
    public ?bool $usageComplete;

    /**
     * This is the model that was used during the call.
     *
     * When the cost is attributed to the configured assistant model, it matches
     * one of the following:
     * - `call.assistant.model`,
     * - `call.assistantId->model`,
     * - `call.squad[n].assistant.model`,
     * - `call.squad[n].assistantId->model`,
     * - `call.squadId->[n].assistant.model`,
     * - `call.squadId->[n].assistantId->model`.
     *
     * GPT-Live reports the provider-selected model when available, otherwise the
     * checkpoint requested at session startup. This can differ from the assistant model.
     *
     * @var array<string, mixed> $model
     */
    #[JsonProperty('model'), ArrayType(['string' => 'mixed'])]
    public array $model;

    /**
     * @var float $promptTokens This is the number of prompt tokens used in the call. These should be total prompt tokens used in the call for single assistant calls, while squad calls will have multiple model costs one for each assistant that was used.
     */
    #[JsonProperty('promptTokens')]
    public float $promptTokens;

    /**
     * @var float $completionTokens This is the number of completion tokens generated in the call. These should be total completion tokens used in the call for single assistant calls, while squad calls will have multiple model costs one for each assistant that was used.
     */
    #[JsonProperty('completionTokens')]
    public float $completionTokens;

    /**
     * @var ?float $cachedPromptTokens This is the number of cached prompt tokens used in the call. This is only applicable to certain providers (e.g., OpenAI, Azure OpenAI) that support prompt caching. Cached tokens are billed at a discounted rate.
     */
    #[JsonProperty('cachedPromptTokens')]
    public ?float $cachedPromptTokens;

    /**
     * This is the number of reasoning tokens generated in the call. This is only applicable to reasoning models (e.g., OpenAI o-series, GPT-5) on providers that report them.
     *
     * This is a **subset of `completionTokens`**, not an addition to it: reasoning tokens are already counted in `completionTokens` and are already billed at the output-token rate. It is reported separately for visibility only and does not affect `cost`.
     *
     * @var ?float $reasoningTokens
     */
    #[JsonProperty('reasoningTokens')]
    public ?float $reasoningTokens;

    /**
     * This is the cost split by OpenAI service tier. It is only set on call costs, and only when OpenAI reported the tier it served for a request that asked for Fast mode.
     *
     * There is one row per reported tier, plus one row without `serviceTier` for usage with no reported tier. The rows add up to the token counts above, and to `cost` within rounding.
     *
     * @var ?array<ModelCostServiceTierBreakdown> $serviceTierBreakdown
     */
    #[JsonProperty('serviceTierBreakdown'), ArrayType([ModelCostServiceTierBreakdown::class])]
    public ?array $serviceTierBreakdown;

    /**
     * @var float $cost This is the cost of the component in USD.
     */
    #[JsonProperty('cost')]
    public float $cost;

    /**
     * @param array{
     *   model: array<string, mixed>,
     *   promptTokens: float,
     *   completionTokens: float,
     *   cost: float,
     *   seconds?: ?float,
     *   usageComplete?: ?bool,
     *   cachedPromptTokens?: ?float,
     *   reasoningTokens?: ?float,
     *   serviceTierBreakdown?: ?array<ModelCostServiceTierBreakdown>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->seconds = $values['seconds'] ?? null;
        $this->usageComplete = $values['usageComplete'] ?? null;
        $this->model = $values['model'];
        $this->promptTokens = $values['promptTokens'];
        $this->completionTokens = $values['completionTokens'];
        $this->cachedPromptTokens = $values['cachedPromptTokens'] ?? null;
        $this->reasoningTokens = $values['reasoningTokens'] ?? null;
        $this->serviceTierBreakdown = $values['serviceTierBreakdown'] ?? null;
        $this->cost = $values['cost'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
