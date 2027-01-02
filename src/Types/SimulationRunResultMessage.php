<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SimulationRunResultMessage extends JsonSerializableType
{
    /**
     * @var ?SimulationRunResultMessagePhoneNumber $phoneNumber This is the phone number that the message is associated with.
     */
    #[JsonProperty('phoneNumber')]
    public ?SimulationRunResultMessagePhoneNumber $phoneNumber;

    /**
     * This is the version label (e.g. `v3`) of the assistant the call was
     * configured with. `null` for inline assistants, squad/workflow calls,
     * pre-resolution assistant-request messages, and orgs not on
     * assistant versioning.
     *
     * @var ?string $assistantVersion
     */
    #[JsonProperty('assistantVersion')]
    public ?string $assistantVersion;

    /**
     * @var value-of<SimulationRunResultMessageType> $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var string $runId
     */
    #[JsonProperty('runId')]
    public string $runId;

    /**
     * @var bool $isSimulation
     */
    #[JsonProperty('isSimulation')]
    public bool $isSimulation;

    /**
     * @var value-of<SimulationRunResultMessageStatus> $status Individual cancellations take precedence over failures, matching the parent run. Inspect itemCounts.failed even when canceled.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var float $durationMs Milliseconds from queueing to completion, including evaluation.
     */
    #[JsonProperty('durationMs')]
    public float $durationMs;

    /**
     * @var SimulationRunResultCounts $itemCounts
     */
    #[JsonProperty('itemCounts')]
    public SimulationRunResultCounts $itemCounts;

    /**
     * @var array<SimulationRunResultFailure> $failures Up to 100 failed iterations, ordered by run item ID.
     */
    #[JsonProperty('failures'), ArrayType([SimulationRunResultFailure::class])]
    public array $failures;

    /**
     * @var bool $failuresTruncated True when failure details were unavailable or exceeded 100 items or 10 entries per check list. Page through GET /eval/simulation/run/{id}/item?status=failed&limit=100&page=1 for full results.
     */
    #[JsonProperty('failuresTruncated')]
    public bool $failuresTruncated;

    /**
     * @var ?float $timestamp This is the timestamp of the message.
     */
    #[JsonProperty('timestamp')]
    public ?float $timestamp;

    /**
     * @var ?Call $call This is the call that the message is associated with.
     */
    #[JsonProperty('call')]
    public ?Call $call;

    /**
     * @var ?CreateCustomerDto $customer This is the customer that the message is associated with.
     */
    #[JsonProperty('customer')]
    public ?CreateCustomerDto $customer;

    /**
     * @var ?CreateAssistantDto $assistant This is the assistant that the message is associated with.
     */
    #[JsonProperty('assistant')]
    public ?CreateAssistantDto $assistant;

    /**
     * @param array{
     *   type: value-of<SimulationRunResultMessageType>,
     *   runId: string,
     *   isSimulation: bool,
     *   status: value-of<SimulationRunResultMessageStatus>,
     *   durationMs: float,
     *   itemCounts: SimulationRunResultCounts,
     *   failures: array<SimulationRunResultFailure>,
     *   failuresTruncated: bool,
     *   phoneNumber?: ?SimulationRunResultMessagePhoneNumber,
     *   assistantVersion?: ?string,
     *   timestamp?: ?float,
     *   call?: ?Call,
     *   customer?: ?CreateCustomerDto,
     *   assistant?: ?CreateAssistantDto,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->phoneNumber = $values['phoneNumber'] ?? null;
        $this->assistantVersion = $values['assistantVersion'] ?? null;
        $this->type = $values['type'];
        $this->runId = $values['runId'];
        $this->isSimulation = $values['isSimulation'];
        $this->status = $values['status'];
        $this->durationMs = $values['durationMs'];
        $this->itemCounts = $values['itemCounts'];
        $this->failures = $values['failures'];
        $this->failuresTruncated = $values['failuresTruncated'];
        $this->timestamp = $values['timestamp'] ?? null;
        $this->call = $values['call'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->assistant = $values['assistant'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
