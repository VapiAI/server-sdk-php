<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\Union;
use Vapi\Core\Types\ArrayType;

class ToolCompletedResultMessage extends JsonSerializableType
{
    /**
     * @var (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     * ) $result The result of the tool call. Usually text, but a JSON value returned by your server is passed through unchanged.
     */
    #[JsonProperty('result'), Union('string', 'float', 'bool', ['mixed'], ['string' => 'mixed'])]
    public string|float|bool|array $result;

    /**
     * @var string $role The role of the tool call result in the conversation.
     */
    #[JsonProperty('role')]
    public string $role;

    /**
     * @var string $toolCallId The ID of the tool call.
     */
    #[JsonProperty('toolCallId')]
    public string $toolCallId;

    /**
     * @var string $name The name of the tool that returned the result.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var float $time The timestamp when the message was sent.
     */
    #[JsonProperty('time')]
    public float $time;

    /**
     * @var float $secondsFromStart The number of seconds from the start of the conversation.
     */
    #[JsonProperty('secondsFromStart')]
    public float $secondsFromStart;

    /**
     * @var ?array<string, mixed> $metadata The metadata for the tool call result.
     */
    #[JsonProperty('metadata'), ArrayType(['string' => 'mixed'])]
    public ?array $metadata;

    /**
     * Warnings raised for this tool call result, e.g. when the response is
     * larger than recommended for voice AI context windows.
     *
     * @var ?array<ToolCallResultMessageWarning> $warnings
     */
    #[JsonProperty('warnings'), ArrayType([ToolCallResultMessageWarning::class])]
    public ?array $warnings;

    /**
     * @param array{
     *   result: (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     * ),
     *   role: string,
     *   toolCallId: string,
     *   name: string,
     *   time: float,
     *   secondsFromStart: float,
     *   metadata?: ?array<string, mixed>,
     *   warnings?: ?array<ToolCallResultMessageWarning>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->result = $values['result'];
        $this->role = $values['role'];
        $this->toolCallId = $values['toolCallId'];
        $this->name = $values['name'];
        $this->time = $values['time'];
        $this->secondsFromStart = $values['secondsFromStart'];
        $this->metadata = $values['metadata'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
