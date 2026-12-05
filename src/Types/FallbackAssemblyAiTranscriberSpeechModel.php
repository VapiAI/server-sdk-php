<?php

namespace Vapi\Types;

enum FallbackAssemblyAiTranscriberSpeechModel: string
{
    case UniversalStreamingEnglish = "universal-streaming-english";
    case UniversalStreamingMultilingual = "universal-streaming-multilingual";
    case Universal35Pro = "universal-3-5-pro";
    case Universal36Pro = "universal-3-6-pro";
    case AssemblyaiStt37RealtimeAgent = "assemblyai-stt-3-7-realtime-agent";
    case AssemblyaiStt37Realtime = "assemblyai-stt-3-7-realtime";
}
