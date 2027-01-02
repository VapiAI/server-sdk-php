<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SimulationRunResultCounts extends JsonSerializableType
{
    /**
     * @var float $total All iterations in the run.
     */
    #[JsonProperty('total')]
    public float $total;

    /**
     * @var float $passed
     */
    #[JsonProperty('passed')]
    public float $passed;

    /**
     * @var float $failed Includes grading and execution failures.
     */
    #[JsonProperty('failed')]
    public float $failed;

    /**
     * @var float $canceled
     */
    #[JsonProperty('canceled')]
    public float $canceled;

    /**
     * @param array{
     *   total: float,
     *   passed: float,
     *   failed: float,
     *   canceled: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->total = $values['total'];
        $this->passed = $values['passed'];
        $this->failed = $values['failed'];
        $this->canceled = $values['canceled'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
