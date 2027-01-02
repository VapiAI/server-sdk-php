<?php

namespace Vapi\TrafficAllocations\Requests;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\TrafficAllocations\Types\CreateTrafficAllocationDtoAllocationIntent;
use Vapi\Types\CreateTrafficAllocationTargetDto;
use Vapi\Core\Types\ArrayType;
use Vapi\Types\TrafficAllocationIdentitySource;

class CreateTrafficAllocationDto extends JsonSerializableType
{
    /**
     * @var string $assistantId The assistant whose calls this allocation splits.
     */
    #[JsonProperty('assistantId')]
    public string $assistantId;

    /**
     * @var ?value-of<CreateTrafficAllocationDtoAllocationIntent> $allocationIntent 'explicit' splits calls across targets, and is inferred when targets is sent. 'follow-latest' sends every call to the newest published version and is how you stop splitting; it must be sent explicitly.
     */
    #[JsonProperty('allocationIntent')]
    public ?string $allocationIntent;

    /**
     * @var ?array<CreateTrafficAllocationTargetDto> $targets The versions to split calls across. Omit to stop splitting (with allocationIntent 'follow-latest'). Order in this array is the selection order (position).
     */
    #[JsonProperty('targets'), ArrayType([CreateTrafficAllocationTargetDto::class])]
    public ?array $targets;

    /**
     * @var ?bool $repeatCallerStickiness Whether repeat callers stick to one version. When true, callers with a stable identity (phone number or SIP username) always reach the same version within a given split. Set false to draw a fresh random selection for every call, for example when testing a split or when transferred calls share one line. When omitted, keeps the setting of this assistant's most recent explicit allocation, including after a split was stopped (true if it has never had one); null is read as omitted. Send true to reset it. Only valid on explicit allocations.
     */
    #[JsonProperty('repeatCallerStickiness')]
    public ?bool $repeatCallerStickiness;

    /**
     * @var ?TrafficAllocationIdentitySource $identitySource What identifies a repeat caller under this allocation. Defaults to the caller ID (phone number, or SIP username). Set a 'sip-header' or 'variable' source when your telephony bridges calls so that every call arrives with the same caller ID, which would otherwise send every call to one version. Has no effect while repeatCallerStickiness is false. When omitted, keeps the setting of this assistant's most recent explicit allocation, including after a split was stopped (the caller ID if it has never had one); null is read as omitted. Send type 'caller-id' to reset it. Only valid on explicit allocations.
     */
    #[JsonProperty('identitySource')]
    public ?TrafficAllocationIdentitySource $identitySource;

    /**
     * @var ?string $expectedCurrentAllocationId Optional concurrency guard. Omit it and the write applies unconditionally (last write wins, matching every other Vapi update surface). Provide the id of the allocation you last read and the write applies only while that allocation is still governing; any mismatch is a 409 carrying the actual current id.
     */
    #[JsonProperty('expectedCurrentAllocationId')]
    public ?string $expectedCurrentAllocationId;

    /**
     * @var ?string $description An optional note explaining why you made this change.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @param array{
     *   assistantId: string,
     *   allocationIntent?: ?value-of<CreateTrafficAllocationDtoAllocationIntent>,
     *   targets?: ?array<CreateTrafficAllocationTargetDto>,
     *   repeatCallerStickiness?: ?bool,
     *   identitySource?: ?TrafficAllocationIdentitySource,
     *   expectedCurrentAllocationId?: ?string,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->assistantId = $values['assistantId'];
        $this->allocationIntent = $values['allocationIntent'] ?? null;
        $this->targets = $values['targets'] ?? null;
        $this->repeatCallerStickiness = $values['repeatCallerStickiness'] ?? null;
        $this->identitySource = $values['identitySource'] ?? null;
        $this->expectedCurrentAllocationId = $values['expectedCurrentAllocationId'] ?? null;
        $this->description = $values['description'] ?? null;
    }
}
