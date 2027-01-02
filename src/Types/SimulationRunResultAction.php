<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SimulationRunResultAction extends JsonSerializableType
{
    /**
     * @var value-of<SimulationRunResultActionType> $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var ?SimulationRunResultServer $server Omit to use the organization server, its configured headers and secret, and only the credential explicitly selected by its credentialId. No implicit credential fallback is used.
     */
    #[JsonProperty('server')]
    public ?SimulationRunResultServer $server;

    /**
     * @param array{
     *   type: value-of<SimulationRunResultActionType>,
     *   server?: ?SimulationRunResultServer,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->server = $values['server'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
