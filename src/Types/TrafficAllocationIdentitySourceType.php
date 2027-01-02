<?php

namespace Vapi\Types;

enum TrafficAllocationIdentitySourceType: string
{
    case CallerId = "caller-id";
    case SipHeader = "sip-header";
    case Variable = "variable";
}
