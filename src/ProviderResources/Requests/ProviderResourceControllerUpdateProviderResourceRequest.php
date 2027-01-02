<?php

namespace Vapi\ProviderResources\Requests;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Types\UpdateCartesiaPronunciationDictionaryDto;
use Vapi\Types\UpdateElevenLabsPronunciationDictionaryDto;

class ProviderResourceControllerUpdateProviderResourceRequest extends JsonSerializableType
{
    /**
     * @var (
     *    UpdateCartesiaPronunciationDictionaryDto
     *   |UpdateElevenLabsPronunciationDictionaryDto
     * ) $body
     */
    public UpdateCartesiaPronunciationDictionaryDto|UpdateElevenLabsPronunciationDictionaryDto $body;

    /**
     * @param array{
     *   body: (
     *    UpdateCartesiaPronunciationDictionaryDto
     *   |UpdateElevenLabsPronunciationDictionaryDto
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}
