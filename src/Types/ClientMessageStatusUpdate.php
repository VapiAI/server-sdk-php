<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;
use Vapi\Core\Types\Union;

class ClientMessageStatusUpdate extends JsonSerializableType
{
    /**
     * @var ?ClientMessageStatusUpdatePhoneNumber $phoneNumber This is the phone number that the message is associated with.
     */
    #[JsonProperty('phoneNumber')]
    public ?ClientMessageStatusUpdatePhoneNumber $phoneNumber;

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
     * @var value-of<ClientMessageStatusUpdateType> $type This is the type of the message. "status-update" is sent whenever the `call.status` changes.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<ClientMessageStatusUpdateStatus> $status This is the status of the call.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?value-of<ClientMessageStatusUpdateEndedReason> $endedReason This is the reason the call ended. This is only sent if the status is "ended".
     */
    #[JsonProperty('endedReason')]
    public ?string $endedReason;

    /**
     * @var ?array<(
     *    UserMessage
     *   |SystemMessage
     *   |BotMessage
     *   |ToolCallMessage
     *   |ToolCallResultMessage
     * )> $messages These are the conversation messages of the call. This is only sent if the status is "forwarding".
     */
    #[JsonProperty('messages'), ArrayType([new Union(UserMessage::class, SystemMessage::class, BotMessage::class, ToolCallMessage::class, ToolCallResultMessage::class)])]
    public ?array $messages;

    /**
     * @var ?array<OpenAiMessage> $messagesOpenAiFormatted These are the conversation messages of the call. This is only sent if the status is "forwarding".
     */
    #[JsonProperty('messagesOpenAIFormatted'), ArrayType([OpenAiMessage::class])]
    public ?array $messagesOpenAiFormatted;

    /**
     * @var ?ClientMessageStatusUpdateDestination $destination This is the destination the call is being transferred to. This is only sent if the status is "forwarding".
     */
    #[JsonProperty('destination')]
    public ?ClientMessageStatusUpdateDestination $destination;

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
     * @var ?string $transcript This is the transcript of the call. This is only sent if the status is "forwarding".
     */
    #[JsonProperty('transcript')]
    public ?string $transcript;

    /**
     * @var ?string $summary This is the summary of the call. This is only sent if the status is "forwarding".
     */
    #[JsonProperty('summary')]
    public ?string $summary;

    /**
     * @param array{
     *   type: value-of<ClientMessageStatusUpdateType>,
     *   status: value-of<ClientMessageStatusUpdateStatus>,
     *   phoneNumber?: ?ClientMessageStatusUpdatePhoneNumber,
     *   assistantVersion?: ?string,
     *   endedReason?: ?value-of<ClientMessageStatusUpdateEndedReason>,
     *   messages?: ?array<(
     *    UserMessage
     *   |SystemMessage
     *   |BotMessage
     *   |ToolCallMessage
     *   |ToolCallResultMessage
     * )>,
     *   messagesOpenAiFormatted?: ?array<OpenAiMessage>,
     *   destination?: ?ClientMessageStatusUpdateDestination,
     *   timestamp?: ?float,
     *   call?: ?Call,
     *   customer?: ?CreateCustomerDto,
     *   assistant?: ?CreateAssistantDto,
     *   transcript?: ?string,
     *   summary?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->phoneNumber = $values['phoneNumber'] ?? null;
        $this->assistantVersion = $values['assistantVersion'] ?? null;
        $this->type = $values['type'];
        $this->status = $values['status'];
        $this->endedReason = $values['endedReason'] ?? null;
        $this->messages = $values['messages'] ?? null;
        $this->messagesOpenAiFormatted = $values['messagesOpenAiFormatted'] ?? null;
        $this->destination = $values['destination'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
        $this->call = $values['call'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->assistant = $values['assistant'] ?? null;
        $this->transcript = $values['transcript'] ?? null;
        $this->summary = $values['summary'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
