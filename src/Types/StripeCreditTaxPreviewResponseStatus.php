<?php

namespace Vapi\Types;

enum StripeCreditTaxPreviewResponseStatus: string
{
    case Disabled = "disabled";
    case NoLocation = "no_location";
    case Unavailable = "unavailable";
    case Complete = "complete";
}
