<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class ClientMessageAssistantStarted extends JsonSerializableType
{
    /**
     * @var ?ClientMessageAssistantStartedPhoneNumber $phoneNumber This is the phone number that the message is associated with.
     */
    #[JsonProperty('phoneNumber')]
    public ?ClientMessageAssistantStartedPhoneNumber $phoneNumber;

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
     * This is the type of the message. "assistant.started" is sent when an assistant starts on a call: once when the call starts, and again each time the call switches to another assistant. It goes to the client when `assistant.clientMessages` includes it, and to your server when you have a server URL set and `assistant.serverMessages` includes it. Both lists include it by default. After a switch, the settings of the assistant that just started apply.
     *
     * It isn't sent from calls that run on the GPT Live engine, and your server doesn't receive it from simulations.
     *
     * @var value-of<ClientMessageAssistantStartedType> $type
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
     * This is the assistant that just started.
     *
     * For a saved assistant, the payload can also include its `id`, which this type doesn't list.
     *
     * @var CreateAssistantDto $newAssistant
     */
    #[JsonProperty('newAssistant')]
    public CreateAssistantDto $newAssistant;

    /**
     * @param array{
     *   type: value-of<ClientMessageAssistantStartedType>,
     *   newAssistant: CreateAssistantDto,
     *   phoneNumber?: ?ClientMessageAssistantStartedPhoneNumber,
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
        $this->newAssistant = $values['newAssistant'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
