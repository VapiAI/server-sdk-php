<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class UpdateSkillDto extends JsonSerializableType
{
    /**
     * This is the name of the skill. The assistant sees it in the `load_skill`
     * tool, so it must be lowercase letters, digits and single hyphens
     * (kebab-case), at most 64 characters.
     *
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * This is the description of the skill. The assistant reads it to decide
     * when to load the skill, so say what it covers and when to use it.
     *
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * Markdown instructions loaded into the conversation when the assistant
     * calls the `load_skill` tool. Supports call variables such as
     * `{{customer.number}}`, filled in when the skill loads.
     *
     * @var ?string $content
     */
    #[JsonProperty('content')]
    public ?string $content;

    /**
     * These are the function names of the assistant tools this skill owns.
     * Until the assistant loads this skill in a conversation, a call to one of
     * them is refused with a note to load the skill first, so the procedure's
     * steps are in front of the model before it acts. A tool that several
     * skills list is allowed once any of them is loaded. Leave it empty for a
     * skill that only gives instructions.
     *
     * @var ?array<string> $toolNames
     */
    #[JsonProperty('toolNames'), ArrayType(['string'])]
    public ?array $toolNames;

    /**
     * This is optional metadata stored with the skill, such as the remaining
     * frontmatter fields of an imported SKILL.md. Vapi stores it as given and
     * does not read it.
     *
     * @var ?array<string, mixed> $metadata
     */
    #[JsonProperty('metadata'), ArrayType(['string' => 'mixed'])]
    public ?array $metadata;

    /**
     * @param array{
     *   name?: ?string,
     *   description?: ?string,
     *   content?: ?string,
     *   toolNames?: ?array<string>,
     *   metadata?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->content = $values['content'] ?? null;
        $this->toolNames = $values['toolNames'] ?? null;
        $this->metadata = $values['metadata'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
