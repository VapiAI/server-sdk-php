<?php

namespace Vapi\Types;

enum BadRequestErrorBodyCode: string
{
    case PhoneNumberAreaCodeUnavailable = "PHONE_NUMBER_AREA_CODE_UNAVAILABLE";
    case PhoneNumberInventoryUnavailable = "PHONE_NUMBER_INVENTORY_UNAVAILABLE";
}
