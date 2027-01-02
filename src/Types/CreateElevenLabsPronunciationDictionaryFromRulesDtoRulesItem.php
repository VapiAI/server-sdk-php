<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Exception;
use Vapi\Core\Json\JsonDecoder;

class CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem extends JsonSerializableType
{
    /**
     * @var (
     *    'alias'
     *   |'phoneme'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    ElevenLabsAliasRule
     *   |ElevenLabsPhonemeRule
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   type: (
     *    'alias'
     *   |'phoneme'
     *   |'_unknown'
     * ),
     *   value: (
     *    ElevenLabsAliasRule
     *   |ElevenLabsPhonemeRule
     *   |mixed
     * ),
     * } $values
     */
    private function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->value = $values['value'];
    }

    /**
     * @param ElevenLabsAliasRule $alias
     * @return CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem
     */
    public static function alias(ElevenLabsAliasRule $alias): CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem
    {
        return new CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem([
            'type' => 'alias',
            'value' => $alias,
        ]);
    }

    /**
     * @param ElevenLabsPhonemeRule $phoneme
     * @return CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem
     */
    public static function phoneme(ElevenLabsPhonemeRule $phoneme): CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem
    {
        return new CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem([
            'type' => 'phoneme',
            'value' => $phoneme,
        ]);
    }

    /**
     * @return bool
     */
    public function isAlias(): bool
    {
        return $this->value instanceof ElevenLabsAliasRule && $this->type === 'alias';
    }

    /**
     * @return ElevenLabsAliasRule
     */
    public function asAlias(): ElevenLabsAliasRule
    {
        if (!($this->value instanceof ElevenLabsAliasRule && $this->type === 'alias')) {
            throw new Exception(
                "Expected alias; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isPhoneme(): bool
    {
        return $this->value instanceof ElevenLabsPhonemeRule && $this->type === 'phoneme';
    }

    /**
     * @return ElevenLabsPhonemeRule
     */
    public function asPhoneme(): ElevenLabsPhonemeRule
    {
        if (!($this->value instanceof ElevenLabsPhonemeRule && $this->type === 'phoneme')) {
            throw new Exception(
                "Expected phoneme; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        $result['type'] = $this->type;

        $base = parent::jsonSerialize();
        $result = array_merge($base, $result);

        switch ($this->type) {
            case 'alias':
                $value = $this->asAlias()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'phoneme':
                $value = $this->asPhoneme()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case '_unknown':
            default:
                if (is_null($this->value)) {
                    break;
                }
                if ($this->value instanceof JsonSerializableType) {
                    $value = $this->value->jsonSerialize();
                    $result = array_merge($value, $result);
                } elseif (is_array($this->value)) {
                    $result = array_merge($this->value, $result);
                }
        }

        return $result;
    }

    /**
     * @param string $json
     */
    public static function fromJson(string $json): static
    {
        $decodedJson = JsonDecoder::decode($json);
        if (!is_array($decodedJson)) {
            throw new Exception("Unexpected non-array decoded type: " . gettype($decodedJson));
        }
        return self::jsonDeserialize($decodedJson);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonDeserialize(array $data): static
    {
        $args = [];
        if (!array_key_exists('type', $data)) {
            throw new Exception(
                "JSON data is missing property 'type'",
            );
        }
        $type = $data['type'];
        if (!(is_string($type))) {
            throw new Exception(
                "Expected property 'type' in JSON data to be string, instead received " . get_debug_type($data['type']),
            );
        }

        $args['type'] = $type;
        switch ($type) {
            case 'alias':
                $args['value'] = ElevenLabsAliasRule::jsonDeserialize($data);
                break;
            case 'phoneme':
                $args['value'] = ElevenLabsPhonemeRule::jsonDeserialize($data);
                break;
            case '_unknown':
            default:
                $args['type'] = '_unknown';
                $args['value'] = $data;
        }

        // @phpstan-ignore-next-line
        return new static($args);
    }
}
