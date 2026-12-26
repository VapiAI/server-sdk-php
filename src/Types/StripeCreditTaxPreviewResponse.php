<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class StripeCreditTaxPreviewResponse extends JsonSerializableType
{
    /**
     * @var value-of<StripeCreditTaxPreviewResponseStatus> $status Whether the tax below is real; any other status means the card is charged the subtotal.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var float $subtotalCents Credits bought, in cents.
     */
    #[JsonProperty('subtotalCents')]
    public float $subtotalCents;

    /**
     * @var float $taxCents Sales tax added on top, in cents; 0 unless `status` is `complete`.
     */
    #[JsonProperty('taxCents')]
    public float $taxCents;

    /**
     * @var float $totalCents What the card is charged, in cents.
     */
    #[JsonProperty('totalCents')]
    public float $totalCents;

    /**
     * @param array{
     *   status: value-of<StripeCreditTaxPreviewResponseStatus>,
     *   subtotalCents: float,
     *   taxCents: float,
     *   totalCents: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->status = $values['status'];
        $this->subtotalCents = $values['subtotalCents'];
        $this->taxCents = $values['taxCents'];
        $this->totalCents = $values['totalCents'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
