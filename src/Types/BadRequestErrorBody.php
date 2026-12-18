<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\Union;

class BadRequestErrorBody extends JsonSerializableType
{
    /**
     * @var int $statusCode
     */
    #[JsonProperty('statusCode')]
    public int $statusCode;

    /**
     * @var (
     *    string
     *   |array<string>
     * ) $message
     */
    #[JsonProperty('message'), Union('string', ['string'])]
    public string|array $message;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var ?value-of<BadRequestErrorBodyCode> $code
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @param array{
     *   statusCode: int,
     *   message: (
     *    string
     *   |array<string>
     * ),
     *   error?: ?string,
     *   code?: ?value-of<BadRequestErrorBodyCode>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->statusCode = $values['statusCode'];
        $this->message = $values['message'];
        $this->error = $values['error'] ?? null;
        $this->code = $values['code'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
