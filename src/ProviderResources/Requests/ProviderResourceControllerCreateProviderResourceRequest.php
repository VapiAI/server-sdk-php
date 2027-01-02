<?php

namespace Vapi\ProviderResources\Requests;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Types\CreateCartesiaPronunciationDictionaryDto;
use Vapi\Types\CreateElevenLabsPronunciationDictionaryFromRulesDto;

class ProviderResourceControllerCreateProviderResourceRequest extends JsonSerializableType
{
    /**
     * @var (
     *    CreateCartesiaPronunciationDictionaryDto
     *   |CreateElevenLabsPronunciationDictionaryFromRulesDto
     * ) $body
     */
    public CreateCartesiaPronunciationDictionaryDto|CreateElevenLabsPronunciationDictionaryFromRulesDto $body;

    /**
     * @param array{
     *   body: (
     *    CreateCartesiaPronunciationDictionaryDto
     *   |CreateElevenLabsPronunciationDictionaryFromRulesDto
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}
