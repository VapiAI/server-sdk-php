<?php

namespace Vapi\Types;

enum CallHealthDashboardGoalCallDtoAssessmentState: string
{
    case Pending = "pending";
    case Unavailable = "unavailable";
    case Skipped = "skipped";
    case Error = "error";
    case Excluded = "excluded";
    case Complete = "complete";
    case Partial = "partial";
}
