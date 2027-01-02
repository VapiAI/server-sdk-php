<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\Union;

class ServerMessage extends JsonSerializableType
{
    /**
     * These are all the messages that can be sent to your server before, after and during the call. Configure the messages you'd like to receive in `assistant.serverMessages`. The simulation.run.result hook uses its own server URL or the organization server. Deduplicate this best-effort event by type and runId. Reconcile missing deliveries with GET /eval/simulation/run/{id}.
     *
     * Call messages use the following server precedence order:
     *
     * 1. `tool.server.url` (if configured, and only for "tool-calls" message)
     * 2. `assistant.serverUrl` (if configure)
     * 3. `phoneNumber.serverUrl` (if configured)
     * 4. `org.serverUrl` (if configured)
     *
     * @var (
     *    ServerMessageAssistantRequest
     *   |ServerMessageAssistantStarted
     *   |ServerMessageConversationUpdate
     *   |ServerMessageEndOfCallReport
     *   |ServerMessageHandoffDestinationRequest
     *   |ServerMessageHang
     *   |ServerMessageKnowledgeBaseRequest
     *   |ServerMessageModelOutput
     *   |ServerMessagePhoneCallControl
     *   |ServerMessageSpeechUpdate
     *   |ServerMessageStatusUpdate
     *   |ServerMessageToolCalls
     *   |ServerMessageToolCompleted
     *   |ServerMessageTransferDestinationRequest
     *   |ServerMessageTransferUpdate
     *   |ServerMessageTranscript
     *   |ServerMessageUserInterrupted
     *   |ServerMessageLanguageChangeDetected
     *   |ServerMessageVoiceInput
     *   |ServerMessageAssistantSpeech
     *   |ServerMessageVoiceRequest
     *   |ServerMessageCallEndpointingRequest
     *   |ServerMessageChatCreated
     *   |ServerMessageChatDeleted
     *   |ServerMessageSessionCreated
     *   |ServerMessageSessionUpdated
     *   |ServerMessageSessionDeleted
     *   |ServerMessageCallDeleted
     *   |ServerMessageCallDeleteFailed
     *   |ServerMessageCallArtifactUpload
     *   |ServerMessageProviderFailed
     *   |ServerMessageCampaignPredial
     *   |SimulationRunResultMessage
     * ) $message
     */
    #[JsonProperty('message'), Union(ServerMessageAssistantRequest::class, ServerMessageAssistantStarted::class, ServerMessageConversationUpdate::class, ServerMessageEndOfCallReport::class, ServerMessageHandoffDestinationRequest::class, ServerMessageHang::class, ServerMessageKnowledgeBaseRequest::class, ServerMessageModelOutput::class, ServerMessagePhoneCallControl::class, ServerMessageSpeechUpdate::class, ServerMessageStatusUpdate::class, ServerMessageToolCalls::class, ServerMessageToolCompleted::class, ServerMessageTransferDestinationRequest::class, ServerMessageTransferUpdate::class, ServerMessageTranscript::class, ServerMessageUserInterrupted::class, ServerMessageLanguageChangeDetected::class, ServerMessageVoiceInput::class, ServerMessageAssistantSpeech::class, ServerMessageVoiceRequest::class, ServerMessageCallEndpointingRequest::class, ServerMessageChatCreated::class, ServerMessageChatDeleted::class, ServerMessageSessionCreated::class, ServerMessageSessionUpdated::class, ServerMessageSessionDeleted::class, ServerMessageCallDeleted::class, ServerMessageCallDeleteFailed::class, ServerMessageCallArtifactUpload::class, ServerMessageProviderFailed::class, ServerMessageCampaignPredial::class, SimulationRunResultMessage::class)]
    public ServerMessageAssistantRequest|ServerMessageAssistantStarted|ServerMessageConversationUpdate|ServerMessageEndOfCallReport|ServerMessageHandoffDestinationRequest|ServerMessageHang|ServerMessageKnowledgeBaseRequest|ServerMessageModelOutput|ServerMessagePhoneCallControl|ServerMessageSpeechUpdate|ServerMessageStatusUpdate|ServerMessageToolCalls|ServerMessageToolCompleted|ServerMessageTransferDestinationRequest|ServerMessageTransferUpdate|ServerMessageTranscript|ServerMessageUserInterrupted|ServerMessageLanguageChangeDetected|ServerMessageVoiceInput|ServerMessageAssistantSpeech|ServerMessageVoiceRequest|ServerMessageCallEndpointingRequest|ServerMessageChatCreated|ServerMessageChatDeleted|ServerMessageSessionCreated|ServerMessageSessionUpdated|ServerMessageSessionDeleted|ServerMessageCallDeleted|ServerMessageCallDeleteFailed|ServerMessageCallArtifactUpload|ServerMessageProviderFailed|ServerMessageCampaignPredial|SimulationRunResultMessage $message;

    /**
     * @param array{
     *   message: (
     *    ServerMessageAssistantRequest
     *   |ServerMessageAssistantStarted
     *   |ServerMessageConversationUpdate
     *   |ServerMessageEndOfCallReport
     *   |ServerMessageHandoffDestinationRequest
     *   |ServerMessageHang
     *   |ServerMessageKnowledgeBaseRequest
     *   |ServerMessageModelOutput
     *   |ServerMessagePhoneCallControl
     *   |ServerMessageSpeechUpdate
     *   |ServerMessageStatusUpdate
     *   |ServerMessageToolCalls
     *   |ServerMessageToolCompleted
     *   |ServerMessageTransferDestinationRequest
     *   |ServerMessageTransferUpdate
     *   |ServerMessageTranscript
     *   |ServerMessageUserInterrupted
     *   |ServerMessageLanguageChangeDetected
     *   |ServerMessageVoiceInput
     *   |ServerMessageAssistantSpeech
     *   |ServerMessageVoiceRequest
     *   |ServerMessageCallEndpointingRequest
     *   |ServerMessageChatCreated
     *   |ServerMessageChatDeleted
     *   |ServerMessageSessionCreated
     *   |ServerMessageSessionUpdated
     *   |ServerMessageSessionDeleted
     *   |ServerMessageCallDeleted
     *   |ServerMessageCallDeleteFailed
     *   |ServerMessageCallArtifactUpload
     *   |ServerMessageProviderFailed
     *   |ServerMessageCampaignPredial
     *   |SimulationRunResultMessage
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
