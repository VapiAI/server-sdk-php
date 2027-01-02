<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\Union;

class ClientMessage extends JsonSerializableType
{
    /**
     * @var (
     *    ClientMessageWorkflowNodeStarted
     *   |ClientMessageAssistantStarted
     *   |ClientMessageConversationUpdate
     *   |ClientMessageHang
     *   |ClientMessageMetadata
     *   |ClientMessageModelOutput
     *   |ClientMessageSpeechUpdate
     *   |ClientMessageStatusUpdate
     *   |ClientMessageTranscript
     *   |ClientMessageToolCalls
     *   |ClientMessageToolCallsResult
     *   |ClientMessageToolCompleted
     *   |ClientMessageTransferUpdate
     *   |ClientMessageUserInterrupted
     *   |ClientMessageLanguageChangeDetected
     *   |ClientMessageVoiceInput
     *   |ClientMessageAssistantSpeech
     *   |ClientMessageChatCreated
     *   |ClientMessageChatDeleted
     *   |ClientMessageSessionCreated
     *   |ClientMessageSessionUpdated
     *   |ClientMessageSessionDeleted
     *   |ClientMessageCallDeleted
     *   |ClientMessageCallDeleteFailed
     *   |ClientMessageGuardrailEvent
     * ) $message These are all the messages that can be sent to the client-side SDKs during the call. Configure the messages you'd like to receive in `assistant.clientMessages`.
     */
    #[JsonProperty('message'), Union(ClientMessageWorkflowNodeStarted::class, ClientMessageAssistantStarted::class, ClientMessageConversationUpdate::class, ClientMessageHang::class, ClientMessageMetadata::class, ClientMessageModelOutput::class, ClientMessageSpeechUpdate::class, ClientMessageStatusUpdate::class, ClientMessageTranscript::class, ClientMessageToolCalls::class, ClientMessageToolCallsResult::class, ClientMessageToolCompleted::class, ClientMessageTransferUpdate::class, ClientMessageUserInterrupted::class, ClientMessageLanguageChangeDetected::class, ClientMessageVoiceInput::class, ClientMessageAssistantSpeech::class, ClientMessageChatCreated::class, ClientMessageChatDeleted::class, ClientMessageSessionCreated::class, ClientMessageSessionUpdated::class, ClientMessageSessionDeleted::class, ClientMessageCallDeleted::class, ClientMessageCallDeleteFailed::class, ClientMessageGuardrailEvent::class)]
    public ClientMessageWorkflowNodeStarted|ClientMessageAssistantStarted|ClientMessageConversationUpdate|ClientMessageHang|ClientMessageMetadata|ClientMessageModelOutput|ClientMessageSpeechUpdate|ClientMessageStatusUpdate|ClientMessageTranscript|ClientMessageToolCalls|ClientMessageToolCallsResult|ClientMessageToolCompleted|ClientMessageTransferUpdate|ClientMessageUserInterrupted|ClientMessageLanguageChangeDetected|ClientMessageVoiceInput|ClientMessageAssistantSpeech|ClientMessageChatCreated|ClientMessageChatDeleted|ClientMessageSessionCreated|ClientMessageSessionUpdated|ClientMessageSessionDeleted|ClientMessageCallDeleted|ClientMessageCallDeleteFailed|ClientMessageGuardrailEvent $message;

    /**
     * @param array{
     *   message: (
     *    ClientMessageWorkflowNodeStarted
     *   |ClientMessageAssistantStarted
     *   |ClientMessageConversationUpdate
     *   |ClientMessageHang
     *   |ClientMessageMetadata
     *   |ClientMessageModelOutput
     *   |ClientMessageSpeechUpdate
     *   |ClientMessageStatusUpdate
     *   |ClientMessageTranscript
     *   |ClientMessageToolCalls
     *   |ClientMessageToolCallsResult
     *   |ClientMessageToolCompleted
     *   |ClientMessageTransferUpdate
     *   |ClientMessageUserInterrupted
     *   |ClientMessageLanguageChangeDetected
     *   |ClientMessageVoiceInput
     *   |ClientMessageAssistantSpeech
     *   |ClientMessageChatCreated
     *   |ClientMessageChatDeleted
     *   |ClientMessageSessionCreated
     *   |ClientMessageSessionUpdated
     *   |ClientMessageSessionDeleted
     *   |ClientMessageCallDeleted
     *   |ClientMessageCallDeleteFailed
     *   |ClientMessageGuardrailEvent
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->message = $values['message'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
