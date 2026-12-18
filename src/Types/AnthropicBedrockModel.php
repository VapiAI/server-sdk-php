<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * Configuration for generating assistant responses with Anthropic models through Amazon Bedrock, including model, prompts, tools, knowledge-base access, reasoning, and generation settings.
 */
class AnthropicBedrockModel extends JsonSerializableType
{
    /**
     * @var ?array<OpenAiMessage> $messages This is the starting state for the conversation.
     */
    #[JsonProperty('messages'), ArrayType([OpenAiMessage::class])]
    public ?array $messages;

    /**
     * These are the tools that the assistant can use during the call. To use existing tools, use `toolIds`.
     *
     * Both `tools` and `toolIds` can be used together.
     *
     * @var ?array<AnthropicBedrockModelToolsItem> $tools
     */
    #[JsonProperty('tools'), ArrayType([AnthropicBedrockModelToolsItem::class])]
    public ?array $tools;

    /**
     * These are the tools that the assistant can use during the call. To use transient tools, use `tools`.
     *
     * Both `tools` and `toolIds` can be used together.
     *
     * @var ?array<string> $toolIds
     */
    #[JsonProperty('toolIds'), ArrayType(['string'])]
    public ?array $toolIds;

    /**
     * These are version-pinned references to tools. Each entry pins a specific
     * version of a tool by `(toolId, version)`. When the same `toolId` appears
     * in both `toolIds` and `toolRefs[]`, the `toolRefs` pin wins (the
     * `toolIds` entry is dropped at write time).
     *
     * @var ?array<ToolRef> $toolRefs
     */
    #[JsonProperty('toolRefs'), ArrayType([ToolRef::class])]
    public ?array $toolRefs;

    /**
     * [BETA] Skills are in private beta, by invite only. See the
     * [Skills guide](https://docs.vapi.ai/assistants/skills).
     *
     * These are the skills the assistant can load during the call. Each id
     * follows the skill's latest version. To pin a version, use `skillRefs`;
     * a skill in both lists keeps only its pin. An assistant can have at most
     * 20 skills.
     *
     * Skills are meant for saved assistants: attach them to a saved assistant
     * and reference it by `assistantId`. An inline (transient) assistant on
     * `POST /call` skips the checks a save runs, such as the 20-skill cap,
     * duplicate pins and the versioning a pin needs, so pass a saved
     * assistant there too. Configurations stored to run later (saved squads,
     * scheduled and batch calls, campaigns, sessions and similar) refuse
     * skills with a 400 in any assistant model they hold.
     *
     * @var ?array<string> $skillIds
     */
    #[JsonProperty('skillIds'), ArrayType(['string'])]
    public ?array $skillIds;

    /**
     * [BETA] Skills are in private beta, by invite only. See the
     * [Skills guide](https://docs.vapi.ai/assistants/skills).
     *
     * These are version-pinned references to skills. Each entry pins a specific
     * version of a skill by `(skillId, version)`, and each skill can be pinned
     * once. A new pin needs assistant versioning on for the organization. When
     * a skill is in both `skillIds` and `skillRefs`, the pin wins.
     *
     * Where skills can be attached is described on `skillIds`.
     *
     * @var ?array<SkillRef> $skillRefs
     */
    #[JsonProperty('skillRefs'), ArrayType([SkillRef::class])]
    public ?array $skillRefs;

    /**
     * @var ?CreateCustomKnowledgeBaseDto $knowledgeBase These are the options for the knowledge base.
     */
    #[JsonProperty('knowledgeBase')]
    public ?CreateCustomKnowledgeBaseDto $knowledgeBase;

    /**
     * @var value-of<AnthropicBedrockModelModel> $model The specific Anthropic/Claude model that will be used via Bedrock.
     */
    #[JsonProperty('model')]
    public string $model;

    /**
     * @var ?array<value-of<AnthropicBedrockModelFallbackModelsItem>> $fallbackModels At most one same-provider Bedrock fallback model, tried if the primary fails. Cannot be combined with thinking in this release. Resolution uses the call's Bedrock credential region (or ANTHROPIC_BEDROCK_AWS_REGION). Names with no inference profile in that region are skipped and warned, never remapped to US or global. On Vapi EU, fallback names without an EU inference profile are rejected at write time.
     */
    #[JsonProperty('fallbackModels'), ArrayType(['string'])]
    public ?array $fallbackModels;

    /**
     * Reasoning effort for claude-haiku-5-5. `none` turns thinking off. `low` to `max`
     * use adaptive thinking at that effort; higher effort can add latency before the
     * model speaks. Unset means `none`. Rejected for every other model.
     *
     * @var ?value-of<AnthropicBedrockModelReasoningEffort> $reasoningEffort
     */
    #[JsonProperty('reasoningEffort')]
    public ?string $reasoningEffort;

    /**
     * Optional configuration for Anthropic's thinking feature.
     * Only applicable for models that support a thinking budget.
     * Set maxTokens greater than thinking.budgetTokens; the default cap is too small.
     *
     * @var ?AnthropicThinkingConfig $thinking
     */
    #[JsonProperty('thinking')]
    public ?AnthropicThinkingConfig $thinking;

    /**
     * @var ?float $temperature This is the temperature that will be used for calls. Default is 0.5.
     */
    #[JsonProperty('temperature')]
    public ?float $temperature;

    /**
     * This is the max number of tokens that the assistant will be allowed to generate
     * in each turn of the conversation. Default is 250.
     * On gpt-6-luna, claude-haiku-5-5, and claude-sonnet-5-5 no cap is applied
     * unless you set one. The Claude models send their 128,000-token maximum.
     * Reasoning uses output tokens, so a small cap can leave the reply empty.
     *
     * @var ?float $maxTokens
     */
    #[JsonProperty('maxTokens')]
    public ?float $maxTokens;

    /**
     * This determines whether we detect user's emotion while they speak and send it as an additional info to model.
     *
     * Default `false` because the model is usually are good at understanding the user's emotion from text.
     *
     * @default false
     *
     * @var ?bool $emotionRecognitionEnabled
     */
    #[JsonProperty('emotionRecognitionEnabled')]
    public ?bool $emotionRecognitionEnabled;

    /**
     * This sets how many turns at the start of the conversation to use a smaller, faster model from the same provider before switching to the primary model. Example, gpt-3.5-turbo if provider is openai.
     *
     * Default is 0.
     *
     * @default 0
     *
     * @var ?float $numFastTurns
     */
    #[JsonProperty('numFastTurns')]
    public ?float $numFastTurns;

    /**
     * @param array{
     *   model: value-of<AnthropicBedrockModelModel>,
     *   messages?: ?array<OpenAiMessage>,
     *   tools?: ?array<AnthropicBedrockModelToolsItem>,
     *   toolIds?: ?array<string>,
     *   toolRefs?: ?array<ToolRef>,
     *   skillIds?: ?array<string>,
     *   skillRefs?: ?array<SkillRef>,
     *   knowledgeBase?: ?CreateCustomKnowledgeBaseDto,
     *   fallbackModels?: ?array<value-of<AnthropicBedrockModelFallbackModelsItem>>,
     *   reasoningEffort?: ?value-of<AnthropicBedrockModelReasoningEffort>,
     *   thinking?: ?AnthropicThinkingConfig,
     *   temperature?: ?float,
     *   maxTokens?: ?float,
     *   emotionRecognitionEnabled?: ?bool,
     *   numFastTurns?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->messages = $values['messages'] ?? null;
        $this->tools = $values['tools'] ?? null;
        $this->toolIds = $values['toolIds'] ?? null;
        $this->toolRefs = $values['toolRefs'] ?? null;
        $this->skillIds = $values['skillIds'] ?? null;
        $this->skillRefs = $values['skillRefs'] ?? null;
        $this->knowledgeBase = $values['knowledgeBase'] ?? null;
        $this->model = $values['model'];
        $this->fallbackModels = $values['fallbackModels'] ?? null;
        $this->reasoningEffort = $values['reasoningEffort'] ?? null;
        $this->thinking = $values['thinking'] ?? null;
        $this->temperature = $values['temperature'] ?? null;
        $this->maxTokens = $values['maxTokens'] ?? null;
        $this->emotionRecognitionEnabled = $values['emotionRecognitionEnabled'] ?? null;
        $this->numFastTurns = $values['numFastTurns'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
