<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class UpdateDeepgramCredentialDto extends JsonSerializableType
{
    /**
     * @var ?value-of<UpdateDeepgramCredentialDtoProvider> $provider
     */
    #[JsonProperty('provider')]
    public ?string $provider;

    /**
     * @var ?string $apiKey This is not returned in the API.
     */
    #[JsonProperty('apiKey')]
    public ?string $apiKey;

    /**
     * @var ?string $name This is the name of credential. This is just for your reference.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * This is the URL of the Deepgram API to use. Defaults to your region's endpoint, such as api.deepgram.com.
     * In `POST /credential` and `PATCH /credential/{id}`, a host outside `deepgram.com`, such as a self-hosted instance, requires [Vapi's approval](https://docs.vapi.ai/providers/integrations#use-a-self-hosted-deepgram-or-cartesia-endpoint) for your organization.
     * Flux transcription and text-to-speech over WebSocket do not use this URL.
     *
     * @var ?string $apiUrl
     */
    #[JsonProperty('apiUrl')]
    public ?string $apiUrl;

    /**
     * @param array{
     *   provider?: ?value-of<UpdateDeepgramCredentialDtoProvider>,
     *   apiKey?: ?string,
     *   name?: ?string,
     *   apiUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->provider = $values['provider'] ?? null;
        $this->apiKey = $values['apiKey'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->apiUrl = $values['apiUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
