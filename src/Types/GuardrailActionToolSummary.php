<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class GuardrailActionToolSummary extends JsonSerializableType
{
    /**
     * @var string $id Existing saved tool; never an automatically provisioned tool.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $orgId Authenticated owner, also used to scope dashboard caches.
     */
    #[JsonProperty('orgId')]
    public string $orgId;

    /**
     * @var string $name Saved display name, function name, or built-in type as fallback.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<GuardrailActionToolSummaryType> $type Tool variants supported by guardrail execution.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @param array{
     *   id: string,
     *   orgId: string,
     *   name: string,
     *   type: value-of<GuardrailActionToolSummaryType>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->orgId = $values['orgId'];
        $this->name = $values['name'];
        $this->type = $values['type'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
