<?php

namespace Vapi\Types;

enum BackoffPlanType: string
{
    case Fixed = "fixed";
    case Exponential = "exponential";
}
