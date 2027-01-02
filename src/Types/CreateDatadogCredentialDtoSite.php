<?php

namespace Vapi\Types;

enum CreateDatadogCredentialDtoSite: string
{
    case Us1 = "US1";
    case Us3 = "US3";
    case Us5 = "US5";
    case Eu1 = "EU1";
    case Us1Fed = "US1-FED";
    case Us2Fed = "US2-FED";
    case Ap1 = "AP1";
    case Ap2 = "AP2";
    case Uk1 = "UK1";
}
