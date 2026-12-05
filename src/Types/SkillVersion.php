<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;
use DateTime;
use Vapi\Core\Types\Date;

class SkillVersion extends JsonSerializableType
{
    /**
     * @var ?string $versionName Optional human-readable label for this version. Pass `null` to clear.
     */
    #[JsonProperty('versionName')]
    public ?string $versionName;

    /**
     * @var ?string $versionDescription Optional description for this version. Pass `null` to clear.
     */
    #[JsonProperty('versionDescription')]
    public ?string $versionDescription;

    /**
     * @var ?string $name This is the skill name at the time of this version.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $description This is the skill description at the time of this version.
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
     * @var ?array<string, mixed> $metadata This is the skill metadata at the time of this version.
     */
    #[JsonProperty('metadata'), ArrayType(['string' => 'mixed'])]
    public ?array $metadata;

    /**
     * These are the function names of the tools the skill owned at the time of
     * this version.
     *
     * @var ?array<string> $toolNames
     */
    #[JsonProperty('toolNames'), ArrayType(['string'])]
    public ?array $toolNames;

    /**
     * @var string $id This is the unique identifier for the version row.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $orgId This is the unique identifier for the org that owns this version.
     */
    #[JsonProperty('orgId')]
    public string $orgId;

    /**
     * @var string $skillId This is the unique identifier for the skill this version was snapshotted from.
     */
    #[JsonProperty('skillId')]
    public string $skillId;

    /**
     * This is the public monotonic version label, e.g. "v1".
     * System-owned and incremented per skill; never user-supplied.
     *
     * @var string $version
     */
    #[JsonProperty('version')]
    public string $version;

    /**
     * @var string $configHash This is the SHA-256 hex of the snapshotted content used for no-op detection.
     */
    #[JsonProperty('configHash')]
    public string $configHash;

    /**
     * @var ?string $parentVersion This is the prior version label (vN-1). Null on v1 or for branch roots.
     */
    #[JsonProperty('parentVersion')]
    public ?string $parentVersion;

    /**
     * @var ?string $createdBy This is the actor that wrote this version. Email when created via JWT, null when created via API.
     */
    #[JsonProperty('createdBy')]
    public ?string $createdBy;

    /**
     * @var ?DateTime $deletedAt This is the soft-delete timestamp. Null when active.
     */
    #[JsonProperty('deletedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $deletedAt;

    /**
     * @var DateTime $createdAt This is the ISO 8601 date-time string of when the version was created.
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @param array{
     *   id: string,
     *   orgId: string,
     *   skillId: string,
     *   version: string,
     *   configHash: string,
     *   createdAt: DateTime,
     *   versionName?: ?string,
     *   versionDescription?: ?string,
     *   name?: ?string,
     *   description?: ?string,
     *   content?: ?string,
     *   metadata?: ?array<string, mixed>,
     *   toolNames?: ?array<string>,
     *   parentVersion?: ?string,
     *   createdBy?: ?string,
     *   deletedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->versionName = $values['versionName'] ?? null;
        $this->versionDescription = $values['versionDescription'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->content = $values['content'] ?? null;
        $this->metadata = $values['metadata'] ?? null;
        $this->toolNames = $values['toolNames'] ?? null;
        $this->id = $values['id'];
        $this->orgId = $values['orgId'];
        $this->skillId = $values['skillId'];
        $this->version = $values['version'];
        $this->configHash = $values['configHash'];
        $this->parentVersion = $values['parentVersion'] ?? null;
        $this->createdBy = $values['createdBy'] ?? null;
        $this->deletedAt = $values['deletedAt'] ?? null;
        $this->createdAt = $values['createdAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
