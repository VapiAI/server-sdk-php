<?php

namespace Vapi\Skills\Requests;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Skills\Types\SkillControllerFindAllRequestSortOrder;

class SkillControllerFindAllRequest extends JsonSerializableType
{
    /**
     * @var ?float $limit This is the maximum number of items to return. Defaults to 100.
     */
    public ?float $limit;

    /**
     * @var ?float $page This is the page number to return. Defaults to 1.
     */
    public ?float $page;

    /**
     * @var ?value-of<SkillControllerFindAllRequestSortOrder> $sortOrder This is the sort order for pagination. Defaults to 'DESC'.
     */
    public ?string $sortOrder;

    /**
     * @param array{
     *   limit?: ?float,
     *   page?: ?float,
     *   sortOrder?: ?value-of<SkillControllerFindAllRequestSortOrder>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->sortOrder = $values['sortOrder'] ?? null;
    }
}
