<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class UpdateGoogleVertexCredentialDto extends JsonSerializableType
{
    /**
     * @var ?value-of<UpdateGoogleVertexCredentialDtoProvider> $provider
     */
    #[JsonProperty('provider')]
    public ?string $provider;

    /**
     * @var ?string $apiKey Principal-bound Vertex authorization API key. This is not returned in the API.
     */
    #[JsonProperty('apiKey')]
    public ?string $apiKey;

    /**
     * @var ?string $projectId Target Google Cloud project ID for regional Vertex inference.
     */
    #[JsonProperty('projectId')]
    public ?string $projectId;

    /**
     * @var ?string $name This is the name of credential. This is just for your reference.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   provider?: ?value-of<UpdateGoogleVertexCredentialDtoProvider>,
     *   apiKey?: ?string,
     *   projectId?: ?string,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->provider = $values['provider'] ?? null;
        $this->apiKey = $values['apiKey'] ?? null;
        $this->projectId = $values['projectId'] ?? null;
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
