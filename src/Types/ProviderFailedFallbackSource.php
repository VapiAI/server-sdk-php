<?php

namespace Vapi\Types;

enum ProviderFailedFallbackSource: string
{
    case Customer = "customer";
    case Vapi = "vapi";
}
