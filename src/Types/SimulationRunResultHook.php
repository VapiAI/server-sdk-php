<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SimulationRunResultHook extends JsonSerializableType
{
    /**
     * @var value-of<SimulationRunResultHookOn> $on
     */
    #[JsonProperty('on')]
    public string $on;

    /**
     * @var array<SimulationRunResultAction> $do
     */
    #[JsonProperty('do'), ArrayType([SimulationRunResultAction::class])]
    public array $do;

    /**
     * @param array{
     *   on: value-of<SimulationRunResultHookOn>,
     *   do: array<SimulationRunResultAction>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->on = $values['on'];
        $this->do = $values['do'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
