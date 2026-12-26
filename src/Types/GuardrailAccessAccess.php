<?php

namespace Vapi\Types;

enum GuardrailAccessAccess: string
{
    case Enabled = "enabled";
    case ComplianceRestricted = "compliance-restricted";
    case Disabled = "disabled";
}
