<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;
use DateTime;
use Vapi\Core\Types\Date;

class Skill extends JsonSerializableType
{
    /**
     * This is the label of the newest published version, e.g. "v3". Null until
     * the first version is published.
     *
     * @var ?string $latestVersion
     */
    #[JsonProperty('latestVersion')]
    public ?string $latestVersion;

    /**
     * This is the name of the skill. The assistant sees it in the `load_skill`
     * tool, so it must be lowercase letters, digits and single hyphens
     * (kebab-case), at most 64 characters.
     *
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * This is the description of the skill. The assistant reads it to decide
     * when to load the skill, so say what it covers and when to use it.
     *
     * @var string $description
     */
    #[JsonProperty('description')]
    public string $description;

    /**
     * Markdown instructions loaded into the conversation when the assistant
     * calls the `load_skill` tool. Supports call variables such as
     * `{{customer.number}}`, filled in when the skill loads.
     *
     * @var string $content
     */
    #[JsonProperty('content')]
    public string $content;

    /**
     * These are the function names of the assistant tools this skill owns.
     * Until the assistant loads this skill in a conversation, a call to one of
     * them is refused with a note to load the skill first, so the procedure's
     * steps are in front of the model before it acts. A tool that several
     * skills list is allowed once any of them is loaded. Leave it empty for a
     * skill that only gives instructions. `load_skill` is reserved for the tool
     * that loads skills and is refused.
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
     * @var string $id This is the unique identifier for the skill.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $orgId This is the unique identifier for the org that this skill belongs to.
     */
    #[JsonProperty('orgId')]
    public string $orgId;

    /**
     * @var DateTime $createdAt This is the ISO 8601 date-time string of when the skill was created.
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var DateTime $updatedAt This is the ISO 8601 date-time string of when the skill was last updated.
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $updatedAt;

    /**
     * @param array{
     *   name: string,
     *   description: string,
     *   content: string,
     *   id: string,
     *   orgId: string,
     *   createdAt: DateTime,
     *   updatedAt: DateTime,
     *   latestVersion?: ?string,
     *   toolNames?: ?array<string>,
     *   metadata?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->latestVersion = $values['latestVersion'] ?? null;
        $this->name = $values['name'];
        $this->description = $values['description'];
        $this->content = $values['content'];
        $this->toolNames = $values['toolNames'] ?? null;
        $this->metadata = $values['metadata'] ?? null;
        $this->id = $values['id'];
        $this->orgId = $values['orgId'];
        $this->createdAt = $values['createdAt'];
        $this->updatedAt = $values['updatedAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
