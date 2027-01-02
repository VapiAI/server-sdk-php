<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class GuardrailAccess extends JsonSerializableType
{
    /**
     * @var value-of<GuardrailAccessAccess> $access Only `enabled` may configure guardrails. `compliance-restricted` means the organization's compliance settings, or a HIPAA route this deployment cannot run, keep guardrails off; `disabled` means guardrails are not rolled out to it.
     */
    #[JsonProperty('access')]
    public string $access;

    /**
     * @param array{
     *   access: value-of<GuardrailAccessAccess>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->access = $values['access'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
