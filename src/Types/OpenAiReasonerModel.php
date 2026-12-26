<?php

namespace Vapi\Types;

enum OpenAiReasonerModel: string
{
    case Gpt56Sol = "gpt-5.6-sol";
    case Gpt56Terra = "gpt-5.6-terra";
    case Gpt56Luna = "gpt-5.6-luna";
    case Gpt62Sol = "gpt-6.2-sol";
    case Gpt61Terra = "gpt-6.1-terra";
    case Gpt6Luna = "gpt-6-luna";
}
