<?php

namespace Vapi\Types;

enum GuardrailArgumentSchemaTypeZero: string
{
    case String = "string";
    case Number = "number";
    case Integer = "integer";
    case Boolean = "boolean";
    case Array = "array";
    case Object = "object";
    case Null = "null";
}
