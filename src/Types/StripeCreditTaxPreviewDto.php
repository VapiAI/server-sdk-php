<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class StripeCreditTaxPreviewDto extends JsonSerializableType
{
    /**
     * @var float $amount Dollars of credits to buy; the invoice subtotal.
     */
    #[JsonProperty('amount')]
    public float $amount;

    /**
     * @var ?string $country Two-letter country typed for a new card. Omitted: the saved card's or the customer's location is used.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $postalCode ZIP or postal code typed for a new card.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @param array{
     *   amount: float,
     *   country?: ?string,
     *   postalCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->amount = $values['amount'];
        $this->country = $values['country'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
