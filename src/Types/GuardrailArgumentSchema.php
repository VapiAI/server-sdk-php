<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\Union;
use Vapi\Core\Types\ArrayType;

class GuardrailArgumentSchema extends JsonSerializableType
{
    /**
     * @var (
     *    value-of<GuardrailArgumentSchemaTypeZero>
     *   |array<value-of<GuardrailArgumentSchemaTypeOneItem>>
     * )|null $type
     */
    #[JsonProperty('type'), Union('string', ['string'], 'null')]
    public string|array|null $type;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $pattern
     */
    #[JsonProperty('pattern')]
    public ?string $pattern;

    /**
     * @var ?string $format
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?string $id
     */
    #[JsonProperty('$id')]
    public ?string $id;

    /**
     * @var ?string $ref
     */
    #[JsonProperty('$ref')]
    public ?string $ref;

    /**
     * @var ?string $regex
     */
    #[JsonProperty('regex')]
    public ?string $regex;

    /**
     * @var ?string $value
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @var ?string $target
     */
    #[JsonProperty('target')]
    public ?string $target;

    /**
     * @var ?string $contentEncoding
     */
    #[JsonProperty('contentEncoding')]
    public ?string $contentEncoding;

    /**
     * @var ?string $contentMediaType
     */
    #[JsonProperty('contentMediaType')]
    public ?string $contentMediaType;

    /**
     * @var ?float $multipleOf
     */
    #[JsonProperty('multipleOf')]
    public ?float $multipleOf;

    /**
     * @var ?float $maximum
     */
    #[JsonProperty('maximum')]
    public ?float $maximum;

    /**
     * @var ?float $exclusiveMaximum
     */
    #[JsonProperty('exclusiveMaximum')]
    public ?float $exclusiveMaximum;

    /**
     * @var ?float $minimum
     */
    #[JsonProperty('minimum')]
    public ?float $minimum;

    /**
     * @var ?float $exclusiveMinimum
     */
    #[JsonProperty('exclusiveMinimum')]
    public ?float $exclusiveMinimum;

    /**
     * @var ?float $maxLength
     */
    #[JsonProperty('maxLength')]
    public ?float $maxLength;

    /**
     * @var ?float $minLength
     */
    #[JsonProperty('minLength')]
    public ?float $minLength;

    /**
     * @var ?float $maxItems
     */
    #[JsonProperty('maxItems')]
    public ?float $maxItems;

    /**
     * @var ?float $minItems
     */
    #[JsonProperty('minItems')]
    public ?float $minItems;

    /**
     * @var ?float $minContains
     */
    #[JsonProperty('minContains')]
    public ?float $minContains;

    /**
     * @var ?float $maxContains
     */
    #[JsonProperty('maxContains')]
    public ?float $maxContains;

    /**
     * @var ?float $maxProperties
     */
    #[JsonProperty('maxProperties')]
    public ?float $maxProperties;

    /**
     * @var ?float $minProperties
     */
    #[JsonProperty('minProperties')]
    public ?float $minProperties;

    /**
     * @var ?bool $uniqueItems
     */
    #[JsonProperty('uniqueItems')]
    public ?bool $uniqueItems;

    /**
     * @var ?bool $readOnly
     */
    #[JsonProperty('readOnly')]
    public ?bool $readOnly;

    /**
     * @var ?bool $writeOnly
     */
    #[JsonProperty('writeOnly')]
    public ?bool $writeOnly;

    /**
     * @var ?array<string> $required
     */
    #[JsonProperty('required'), ArrayType(['string'])]
    public ?array $required;

    /**
     * @var ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )> $properties
     */
    #[JsonProperty('properties'), ArrayType(['string' => new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $properties;

    /**
     * @var ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )> $patternProperties
     */
    #[JsonProperty('patternProperties'), ArrayType(['string' => new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $patternProperties;

    /**
     * @var ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )> $dependentSchemas
     */
    #[JsonProperty('dependentSchemas'), ArrayType(['string' => new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $dependentSchemas;

    /**
     * @var ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )> $definitions
     */
    #[JsonProperty('definitions'), ArrayType(['string' => new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $definitions;

    /**
     * @var ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )> $defs
     */
    #[JsonProperty('$defs'), ArrayType(['string' => new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $defs;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $items
     */
    #[JsonProperty('items'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $items;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $contains
     */
    #[JsonProperty('contains'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $contains;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $propertyNames
     */
    #[JsonProperty('propertyNames'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $propertyNames;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $unevaluatedProperties
     */
    #[JsonProperty('unevaluatedProperties'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $unevaluatedProperties;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $not
     */
    #[JsonProperty('not'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $not;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $if
     */
    #[JsonProperty('if'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $if;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $then
     */
    #[JsonProperty('then'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $then;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $else
     */
    #[JsonProperty('else'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $else;

    /**
     * @var (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null $additionalProperties
     */
    #[JsonProperty('additionalProperties'), Union(GuardrailArgumentSchema::class, 'bool', 'null')]
    public GuardrailArgumentSchema|bool|null $additionalProperties;

    /**
     * @var ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )> $prefixItems
     */
    #[JsonProperty('prefixItems'), ArrayType([new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $prefixItems;

    /**
     * @var ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )> $oneOf
     */
    #[JsonProperty('oneOf'), ArrayType([new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $oneOf;

    /**
     * @var ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )> $anyOf
     */
    #[JsonProperty('anyOf'), ArrayType([new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $anyOf;

    /**
     * @var ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )> $allOf
     */
    #[JsonProperty('allOf'), ArrayType([new Union(GuardrailArgumentSchema::class, 'bool')])]
    public ?array $allOf;

    /**
     * @var ?array<string, array<string>> $dependentRequired
     */
    #[JsonProperty('dependentRequired'), ArrayType(['string' => ['string']])]
    public ?array $dependentRequired;

    /**
     * @var (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaConstFive>
     * )|null $const
     */
    #[JsonProperty('const'), Union('string', 'float', 'bool', ['mixed'], ['string' => 'mixed'], 'null')]
    public string|float|bool|array|null $const;

    /**
     * @var (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaDefaultFive>
     * )|null $default
     */
    #[JsonProperty('default'), Union('string', 'float', 'bool', ['mixed'], ['string' => 'mixed'], 'null')]
    public string|float|bool|array|null $default;

    /**
     * @var ?string $schema
     */
    #[JsonProperty('$schema')]
    public ?string $schema;

    /**
     * @var ?string $comment
     */
    #[JsonProperty('$comment')]
    public ?string $comment;

    /**
     * @var ?array<(
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaEnumItemFive>
     * )> $enum
     */
    #[JsonProperty('enum'), ArrayType([new Union('string', 'float', 'bool', ['mixed'], ['string' => 'mixed'])])]
    public ?array $enum;

    /**
     * @var ?array<(
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaExamplesItemFive>
     * )> $examples
     */
    #[JsonProperty('examples'), ArrayType([new Union('string', 'float', 'bool', ['mixed'], ['string' => 'mixed'])])]
    public ?array $examples;

    /**
     * @param array{
     *   type?: (
     *    value-of<GuardrailArgumentSchemaTypeZero>
     *   |array<value-of<GuardrailArgumentSchemaTypeOneItem>>
     * )|null,
     *   description?: ?string,
     *   title?: ?string,
     *   pattern?: ?string,
     *   format?: ?string,
     *   id?: ?string,
     *   ref?: ?string,
     *   regex?: ?string,
     *   value?: ?string,
     *   target?: ?string,
     *   contentEncoding?: ?string,
     *   contentMediaType?: ?string,
     *   multipleOf?: ?float,
     *   maximum?: ?float,
     *   exclusiveMaximum?: ?float,
     *   minimum?: ?float,
     *   exclusiveMinimum?: ?float,
     *   maxLength?: ?float,
     *   minLength?: ?float,
     *   maxItems?: ?float,
     *   minItems?: ?float,
     *   minContains?: ?float,
     *   maxContains?: ?float,
     *   maxProperties?: ?float,
     *   minProperties?: ?float,
     *   uniqueItems?: ?bool,
     *   readOnly?: ?bool,
     *   writeOnly?: ?bool,
     *   required?: ?array<string>,
     *   properties?: ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   patternProperties?: ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   dependentSchemas?: ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   definitions?: ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   defs?: ?array<string, (
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   items?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   contains?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   propertyNames?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   unevaluatedProperties?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   not?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   if?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   then?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   else?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   additionalProperties?: (
     *    GuardrailArgumentSchema
     *   |bool
     * )|null,
     *   prefixItems?: ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   oneOf?: ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   anyOf?: ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   allOf?: ?array<(
     *    GuardrailArgumentSchema
     *   |bool
     * )>,
     *   dependentRequired?: ?array<string, array<string>>,
     *   const?: (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaConstFive>
     * )|null,
     *   default?: (
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaDefaultFive>
     * )|null,
     *   schema?: ?string,
     *   comment?: ?string,
     *   enum?: ?array<(
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaEnumItemFive>
     * )>,
     *   examples?: ?array<(
     *    string
     *   |float
     *   |bool
     *   |array<mixed>
     *   |array<string, mixed>
     *   |value-of<GuardrailArgumentSchemaExamplesItemFive>
     * )>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->pattern = $values['pattern'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->ref = $values['ref'] ?? null;
        $this->regex = $values['regex'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->target = $values['target'] ?? null;
        $this->contentEncoding = $values['contentEncoding'] ?? null;
        $this->contentMediaType = $values['contentMediaType'] ?? null;
        $this->multipleOf = $values['multipleOf'] ?? null;
        $this->maximum = $values['maximum'] ?? null;
        $this->exclusiveMaximum = $values['exclusiveMaximum'] ?? null;
        $this->minimum = $values['minimum'] ?? null;
        $this->exclusiveMinimum = $values['exclusiveMinimum'] ?? null;
        $this->maxLength = $values['maxLength'] ?? null;
        $this->minLength = $values['minLength'] ?? null;
        $this->maxItems = $values['maxItems'] ?? null;
        $this->minItems = $values['minItems'] ?? null;
        $this->minContains = $values['minContains'] ?? null;
        $this->maxContains = $values['maxContains'] ?? null;
        $this->maxProperties = $values['maxProperties'] ?? null;
        $this->minProperties = $values['minProperties'] ?? null;
        $this->uniqueItems = $values['uniqueItems'] ?? null;
        $this->readOnly = $values['readOnly'] ?? null;
        $this->writeOnly = $values['writeOnly'] ?? null;
        $this->required = $values['required'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->patternProperties = $values['patternProperties'] ?? null;
        $this->dependentSchemas = $values['dependentSchemas'] ?? null;
        $this->definitions = $values['definitions'] ?? null;
        $this->defs = $values['defs'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->contains = $values['contains'] ?? null;
        $this->propertyNames = $values['propertyNames'] ?? null;
        $this->unevaluatedProperties = $values['unevaluatedProperties'] ?? null;
        $this->not = $values['not'] ?? null;
        $this->if = $values['if'] ?? null;
        $this->then = $values['then'] ?? null;
        $this->else = $values['else'] ?? null;
        $this->additionalProperties = $values['additionalProperties'] ?? null;
        $this->prefixItems = $values['prefixItems'] ?? null;
        $this->oneOf = $values['oneOf'] ?? null;
        $this->anyOf = $values['anyOf'] ?? null;
        $this->allOf = $values['allOf'] ?? null;
        $this->dependentRequired = $values['dependentRequired'] ?? null;
        $this->const = $values['const'] ?? null;
        $this->default = $values['default'] ?? null;
        $this->schema = $values['schema'] ?? null;
        $this->comment = $values['comment'] ?? null;
        $this->enum = $values['enum'] ?? null;
        $this->examples = $values['examples'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
