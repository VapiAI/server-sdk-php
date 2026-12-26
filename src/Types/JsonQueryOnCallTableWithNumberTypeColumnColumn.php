<?php

namespace Vapi\Types;

enum JsonQueryOnCallTableWithNumberTypeColumnColumn: string
{
    case AverageGptLiveHandoffLatency = "averageGptLiveHandoffLatency";
    case AverageGptLiveReasonerStepLatency = "averageGptLiveReasonerStepLatency";
    case AverageGptLiveToolLatency = "averageGptLiveToolLatency";
    case Cost = "cost";
    case Duration = "duration";
    case AverageModelLatency = "averageModelLatency";
    case AverageVoiceLatency = "averageVoiceLatency";
    case AverageTranscriberLatency = "averageTranscriberLatency";
    case AverageTurnLatency = "averageTurnLatency";
    case AverageEndpointingLatency = "averageEndpointingLatency";
    case ArtifactStructuredOutputsOutputId = "artifact.structuredOutputs[OutputID]";
}
