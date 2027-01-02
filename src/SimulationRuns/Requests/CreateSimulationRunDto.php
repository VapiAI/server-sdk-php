<?php

namespace Vapi\SimulationRuns\Requests;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\SimulationRuns\Types\CreateSimulationRunDtoSimulationsItem;
use Vapi\Core\Types\ArrayType;
use Vapi\SimulationRuns\Types\CreateSimulationRunDtoTarget;
use Vapi\Types\SimulationRunTransportConfiguration;
use Vapi\Types\SimulationRunResultHook;

class CreateSimulationRunDto extends JsonSerializableType
{
    /**
     * @var ?string $idempotencyKey Makes the request safe to retry. A retry with the same key and the same body returns the run the first request created, with `reused: true`, instead of starting another. Reusing a key with a different body returns 409. Up to 255 printable ASCII characters, scoped to your organization; a key stays bound to its run while the run exists.
     */
    public ?string $idempotencyKey;

    /**
     * @var ?bool $includeTargetStructuredOutputs Generate directly attached target structured outputs. Default false. Enabled extraction may incur additional model charges.
     */
    #[JsonProperty('includeTargetStructuredOutputs')]
    public ?bool $includeTargetStructuredOutputs;

    /**
     * @var array<CreateSimulationRunDtoSimulationsItem> $simulations Array of simulations and/or suites to run
     */
    #[JsonProperty('simulations'), ArrayType([CreateSimulationRunDtoSimulationsItem::class])]
    public array $simulations;

    /**
     * @var CreateSimulationRunDtoTarget $target Target to test against
     */
    #[JsonProperty('target')]
    public CreateSimulationRunDtoTarget $target;

    /**
     * @var ?float $iterations Number of times to run each simulation (default: 1)
     */
    #[JsonProperty('iterations')]
    public ?float $iterations;

    /**
     * @var ?SimulationRunTransportConfiguration $transport Transport configuration for the simulation runs
     */
    #[JsonProperty('transport')]
    public ?SimulationRunTransportConfiguration $transport;

    /**
     * @var ?array<SimulationRunResultHook> $hooks Request one best-effort simulation.run.result after all iterations settle. Requests with a result hook require rollout access (403 if disabled) and either a custom server URL or a configured organization server. Delivery runs in the background with one attempt, no organization backoff and a maximum HTTP timeout of three seconds. Static-IP servers allow extra time for proxy negotiation. Excludes whole-run cancellation and failed admission. Independent of scenario hooks. The destination is omitted from responses. Poll GET /eval/simulation/run/{id} to reconcile missing deliveries.
     */
    #[JsonProperty('hooks'), ArrayType([SimulationRunResultHook::class])]
    public ?array $hooks;

    /**
     * @param array{
     *   simulations: array<CreateSimulationRunDtoSimulationsItem>,
     *   target: CreateSimulationRunDtoTarget,
     *   idempotencyKey?: ?string,
     *   includeTargetStructuredOutputs?: ?bool,
     *   iterations?: ?float,
     *   transport?: ?SimulationRunTransportConfiguration,
     *   hooks?: ?array<SimulationRunResultHook>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->includeTargetStructuredOutputs = $values['includeTargetStructuredOutputs'] ?? null;
        $this->simulations = $values['simulations'];
        $this->target = $values['target'];
        $this->iterations = $values['iterations'] ?? null;
        $this->transport = $values['transport'] ?? null;
        $this->hooks = $values['hooks'] ?? null;
    }
}
