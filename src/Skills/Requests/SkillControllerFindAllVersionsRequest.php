<?php

namespace Vapi\Skills\Requests;

use Vapi\Core\Json\JsonSerializableType;

class SkillControllerFindAllVersionsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $includeDeleted When true, also returns soft-deleted versions. Defaults to false.
     */
    public ?bool $includeDeleted;

    /**
     * @var ?string $cursor Opaque base64-encoded keyset cursor. Omit on first page.
     */
    public ?string $cursor;

    /**
     * @var ?float $limit Page size, defaults to 25, capped at 100.
     */
    public ?float $limit;

    /**
     * @param array{
     *   includeDeleted?: ?bool,
     *   cursor?: ?string,
     *   limit?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->includeDeleted = $values['includeDeleted'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
        $this->limit = $values['limit'] ?? null;
    }
}
