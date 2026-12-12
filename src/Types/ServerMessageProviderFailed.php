<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class ServerMessageProviderFailed extends JsonSerializableType
{
    /**
     * @var ?ServerMessageProviderFailedPhoneNumber $phoneNumber This is the phone number that the message is associated with.
     */
    #[JsonProperty('phoneNumber')]
    public ?ServerMessageProviderFailedPhoneNumber $phoneNumber;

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
     * @var value-of<ServerMessageProviderFailedType> $type Opt in through assistant.serverMessages to receive provider failures during calls.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<ServerMessageProviderFailedComponent> $component The component that encountered the provider failure.
     */
    #[JsonProperty('component')]
    public string $component;

    /**
     * @var ProviderFailedDetails $failed The provider that failed and the reason for the failure.
     */
    #[JsonProperty('failed')]
    public ProviderFailedDetails $failed;

    /**
     * @var ?ProviderFailedFallback $fallback The replacement installed on the call, or null when none was installed.
     */
    #[JsonProperty('fallback')]
    public ?ProviderFailedFallback $fallback;

    /**
     * @var ?float $timestamp This is the timestamp of the message.
     */
    #[JsonProperty('timestamp')]
    public ?float $timestamp;

    /**
     * This is a live version of the `call.artifact`.
     *
     * This matches what is stored on `call.artifact` after the call.
     *
     * @var ?Artifact $artifact
     */
    #[JsonProperty('artifact')]
    public ?Artifact $artifact;

    /**
     * @var ?CreateAssistantDto $assistant This is the assistant that the message is associated with.
     */
    #[JsonProperty('assistant')]
    public ?CreateAssistantDto $assistant;

    /**
     * @var ?CreateCustomerDto $customer This is the customer that the message is associated with.
     */
    #[JsonProperty('customer')]
    public ?CreateCustomerDto $customer;

    /**
     * @var ?Call $call This is the call that the message is associated with.
     */
    #[JsonProperty('call')]
    public ?Call $call;

    /**
     * @var ?Chat $chat This is the chat object.
     */
    #[JsonProperty('chat')]
    public ?Chat $chat;

    /**
     * @param array{
     *   type: value-of<ServerMessageProviderFailedType>,
     *   component: value-of<ServerMessageProviderFailedComponent>,
     *   failed: ProviderFailedDetails,
     *   phoneNumber?: ?ServerMessageProviderFailedPhoneNumber,
     *   assistantVersion?: ?string,
     *   fallback?: ?ProviderFailedFallback,
     *   timestamp?: ?float,
     *   artifact?: ?Artifact,
     *   assistant?: ?CreateAssistantDto,
     *   customer?: ?CreateCustomerDto,
     *   call?: ?Call,
     *   chat?: ?Chat,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->phoneNumber = $values['phoneNumber'] ?? null;
        $this->assistantVersion = $values['assistantVersion'] ?? null;
        $this->type = $values['type'];
        $this->component = $values['component'];
        $this->failed = $values['failed'];
        $this->fallback = $values['fallback'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
        $this->artifact = $values['artifact'] ?? null;
        $this->assistant = $values['assistant'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->call = $values['call'] ?? null;
        $this->chat = $values['chat'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
