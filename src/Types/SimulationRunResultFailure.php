<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SimulationRunResultFailure extends JsonSerializableType
{
    /**
     * @var string $simulationRunItemId
     */
    #[JsonProperty('simulationRunItemId')]
    public string $simulationRunItemId;

    /**
     * @var ?string $simulationId
     */
    #[JsonProperty('simulationId')]
    public ?string $simulationId;

    /**
     * @var float $iterationNumber
     */
    #[JsonProperty('iterationNumber')]
    public float $iterationNumber;

    /**
     * @var value-of<SimulationRunResultFailureReason> $reason
     */
    #[JsonProperty('reason')]
    public string $reason;

    /**
     * @var string $explanation Human-readable explanation without raw errors, transcripts or evaluation content.
     */
    #[JsonProperty('explanation')]
    public string $explanation;

    /**
     * @var ?array<float> $failedEvaluationIndices Zero-based indices in results.evaluations of failed required checks.
     */
    #[JsonProperty('failedEvaluationIndices'), ArrayType(['float'])]
    public ?array $failedEvaluationIndices;

    /**
     * @var ?array<string> $failedLatencyMetrics Latency metrics that failed required checks.
     */
    #[JsonProperty('failedLatencyMetrics'), ArrayType(['string'])]
    public ?array $failedLatencyMetrics;

    /**
     * @var ?array<float> $failedLatencyIndices Zero-based indices in results.latencyEvaluations.
     */
    #[JsonProperty('failedLatencyIndices'), ArrayType(['float'])]
    public ?array $failedLatencyIndices;

    /**
     * @var ?array<float> $failedTranscriptEvaluationIndices Zero-based indices of failed required replay metric checks.
     */
    #[JsonProperty('failedTranscriptEvaluationIndices'), ArrayType(['float'])]
    public ?array $failedTranscriptEvaluationIndices;

    /**
     * @var ?array<float> $failedKeyValueIndices Zero-based indices of required replay key values without an exact match.
     */
    #[JsonProperty('failedKeyValueIndices'), ArrayType(['float'])]
    public ?array $failedKeyValueIndices;

    /**
     * @param array{
     *   simulationRunItemId: string,
     *   iterationNumber: float,
     *   reason: value-of<SimulationRunResultFailureReason>,
     *   explanation: string,
     *   simulationId?: ?string,
     *   failedEvaluationIndices?: ?array<float>,
     *   failedLatencyMetrics?: ?array<string>,
     *   failedLatencyIndices?: ?array<float>,
     *   failedTranscriptEvaluationIndices?: ?array<float>,
     *   failedKeyValueIndices?: ?array<float>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->simulationRunItemId = $values['simulationRunItemId'];
        $this->simulationId = $values['simulationId'] ?? null;
        $this->iterationNumber = $values['iterationNumber'];
        $this->reason = $values['reason'];
        $this->explanation = $values['explanation'];
        $this->failedEvaluationIndices = $values['failedEvaluationIndices'] ?? null;
        $this->failedLatencyMetrics = $values['failedLatencyMetrics'] ?? null;
        $this->failedLatencyIndices = $values['failedLatencyIndices'] ?? null;
        $this->failedTranscriptEvaluationIndices = $values['failedTranscriptEvaluationIndices'] ?? null;
        $this->failedKeyValueIndices = $values['failedKeyValueIndices'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
