<?php

namespace Vapi\Types;

enum GuardrailActionToolDescriptorType: string
{
    case EndCall = "endCall";
    case TransferCall = "transferCall";
    case Function_ = "function";
    case ApiRequest = "apiRequest";
    case Sms = "sms";
}
