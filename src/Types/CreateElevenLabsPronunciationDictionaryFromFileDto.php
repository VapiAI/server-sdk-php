<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class CreateElevenLabsPronunciationDictionaryFromFileDto extends JsonSerializableType
{
    /**
     * @var string $name The name of the pronunciation dictionary, used for identification only
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $description A description of the pronunciation dictionary, used for identification only
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?value-of<CreateElevenLabsPronunciationDictionaryFromFileDtoWorkspaceAccess> $workspaceAccess Workspace access level for the dictionary
     */
    #[JsonProperty('workspaceAccess')]
    public ?string $workspaceAccess;

    /**
     * @var string $file Lexicon .pls file
     */
    #[JsonProperty('file')]
    public string $file;

    /**
     * @param array{
     *   name: string,
     *   file: string,
     *   description?: ?string,
     *   workspaceAccess?: ?value-of<CreateElevenLabsPronunciationDictionaryFromFileDtoWorkspaceAccess>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->description = $values['description'] ?? null;
        $this->workspaceAccess = $values['workspaceAccess'] ?? null;
        $this->file = $values['file'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
