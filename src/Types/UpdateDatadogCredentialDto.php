<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class UpdateDatadogCredentialDto extends JsonSerializableType
{
    /**
     * @var ?value-of<UpdateDatadogCredentialDtoProvider> $provider
     */
    #[JsonProperty('provider')]
    public ?string $provider;

    /**
     * @var ?string $apiKey The Datadog API key. Not returned in the API.
     */
    #[JsonProperty('apiKey')]
    public ?string $apiKey;

    /**
     * @var ?value-of<UpdateDatadogCredentialDtoSite> $site The Datadog site where traces will be sent.
     */
    #[JsonProperty('site')]
    public ?string $site;

    /**
     * @var ?string $name This is the name of credential. This is just for your reference.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   provider?: ?value-of<UpdateDatadogCredentialDtoProvider>,
     *   apiKey?: ?string,
     *   site?: ?value-of<UpdateDatadogCredentialDtoSite>,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->provider = $values['provider'] ?? null;
        $this->apiKey = $values['apiKey'] ?? null;
        $this->site = $values['site'] ?? null;
        $this->name = $values['name'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
