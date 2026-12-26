<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class GuardrailActionToolDescriptor extends JsonSerializableType
{
    /**
     * @var string $id Existing saved tool; never an automatically provisioned tool.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $orgId Authenticated owner, also used to scope dashboard caches.
     */
    #[JsonProperty('orgId')]
    public string $orgId;

    /**
     * @var string $name Saved display name, function name, or built-in type as fallback.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<GuardrailActionToolDescriptorType> $type Tool variants supported by guardrail execution.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var GuardrailArgumentSchema $parameters Normalized invocation schema; SMS presets remain defined for references and are marked read-only.
     */
    #[JsonProperty('parameters')]
    public GuardrailArgumentSchema $parameters;

    /**
     * @var array<string, mixed> $inheritedArguments Read-only SMS recipient/message presets. Credentials and sender settings are excluded.
     */
    #[JsonProperty('inheritedArguments'), ArrayType(['string' => 'mixed'])]
    public array $inheritedArguments;

    /**
     * @var ?GuardrailArgumentSchema $headerParameters Optional direct API header inputs with declared types and optionality; preset literals are excluded.
     */
    #[JsonProperty('headerParameters')]
    public ?GuardrailArgumentSchema $headerParameters;

    /**
     * @var array<string> $variableNames Names the API URL and header templates reference. An action can set them to override the call's own values; none is required, since the call context or a Liquid default can fill them. Direct header inputs are described separately.
     */
    #[JsonProperty('variableNames'), ArrayType(['string'])]
    public array $variableNames;

    /**
     * @var ?array<string> $refusedArgumentNames Argument names an action cannot set on this tool, which save or the runtime refuse: static parameter keys, names the dispatcher would send unencrypted under an encrypted path, body fields left out of the inputs and the keys of objects the body builds, bot_say, and schema fields the transfer runtime folds onto destination. A saved action holding one must drop it. Omitted when there are none.
     */
    #[JsonProperty('refusedArgumentNames'), ArrayType(['string'])]
    public ?array $refusedArgumentNames;

    /**
     * @param array{
     *   id: string,
     *   orgId: string,
     *   name: string,
     *   type: value-of<GuardrailActionToolDescriptorType>,
     *   parameters: GuardrailArgumentSchema,
     *   inheritedArguments: array<string, mixed>,
     *   variableNames: array<string>,
     *   headerParameters?: ?GuardrailArgumentSchema,
     *   refusedArgumentNames?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->orgId = $values['orgId'];
        $this->name = $values['name'];
        $this->type = $values['type'];
        $this->parameters = $values['parameters'];
        $this->inheritedArguments = $values['inheritedArguments'];
        $this->headerParameters = $values['headerParameters'] ?? null;
        $this->variableNames = $values['variableNames'];
        $this->refusedArgumentNames = $values['refusedArgumentNames'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
