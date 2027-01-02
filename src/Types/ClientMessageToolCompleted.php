<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class ClientMessageToolCompleted extends JsonSerializableType
{
    /**
     * @var ?ClientMessageToolCompletedPhoneNumber $phoneNumber This is the phone number that the message is associated with.
     */
    #[JsonProperty('phoneNumber')]
    public ?ClientMessageToolCompletedPhoneNumber $phoneNumber;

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
     * This is the type of the message. "tool.completed" is sent to forward the result of a tool call to the client, and to your server when `assistant.serverMessages` includes it.
     *
     * Your server doesn't receive it from calls that run on the GPT Live engine, from simulations, for tools run by a chat's `session.created` hook, when a chat ends before its tool calls finish, or when a batch of tool calls fails to run as a whole.
     *
     * @var value-of<ClientMessageToolCompletedType> $type
     */
    #[JsonProperty('type')]
    public string $type;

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
     * These are the results of the tool calls, as the assistant received them.
     *
     * A result doesn't always confirm an outcome: an async tool reports success once its request is sent, and a DTMF tool reports success before the digits are sent.
     *
     * @var array<ToolCompletedResultMessage> $messages
     */
    #[JsonProperty('messages'), ArrayType([ToolCompletedResultMessage::class])]
    public array $messages;

    /**
     * @param array{
     *   type: value-of<ClientMessageToolCompletedType>,
     *   messages: array<ToolCompletedResultMessage>,
     *   phoneNumber?: ?ClientMessageToolCompletedPhoneNumber,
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
        $this->timestamp = $values['timestamp'] ?? null;
        $this->call = $values['call'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->assistant = $values['assistant'] ?? null;
        $this->messages = $values['messages'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
