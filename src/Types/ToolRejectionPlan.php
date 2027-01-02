<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * Conditions evaluated to determine whether a requested tool call should be rejected.
 */
class ToolRejectionPlan extends JsonSerializableType
{
    /**
     * This is the list of conditions that must be evaluated.
     *
     * Usage:
     * - If all conditions match (AND logic), the tool call is rejected.
     * - For OR logic at the top level, use a single 'group' condition with operator: 'OR'.
     *
     * @default [] - Empty array means tool always executes
     *
     * @var ?array<ToolRejectionPlanConditionsItem> $conditions
     */
    #[JsonProperty('conditions'), ArrayType([ToolRejectionPlanConditionsItem::class])]
    public ?array $conditions;

    /**
     * This is the message sent to the model as the tool result when this plan rejects a tool call.
     *
     * If not set, the model receives "Tool call rejected based on configured rejection plan".
     * The text is sent as written; it is not rendered as a template.
     * Takes effect only for orgs with the `enable-tool-rejection-custom-message` flag on.
     * Do not put secrets here: it is sent to the model and logged.
     *
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   conditions?: ?array<ToolRejectionPlanConditionsItem>,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->conditions = $values['conditions'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
