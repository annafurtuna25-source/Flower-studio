<?php

class Validator
{
    public static function validate(
        array $data,
        array $rules,
        bool $partial = false
    ): void {
        foreach ($rules as $field => $rule) {

            if (!array_key_exists($field, $data)) {
                if (!$partial && ($rule['required'] ?? false)) {
                    throw new InvalidArgumentException(
                        "Campul $field este obligatoriu."
                    );
                }

                continue;
            }

            $value = $data[$field];

            if ($value === null && ($rule['nullable'] ?? false)) {
                continue;
            }

            if ($value === null) {
                throw new InvalidArgumentException(
                    "Campul $field nu poate fi null."
                );
            }

            switch ($rule['type'] ?? 'string') {

                case 'string':
                    if (!is_string($value)) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa fie text."
                        );
                    }

                    $length = mb_strlen(trim($value));

                    if (isset($rule['min']) &&
                        $length < $rule['min']) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa contina minimum "
                            . $rule['min'] . " caractere."
                        );
                    }

                    if (isset($rule['max']) &&
                        $length > $rule['max']) {
                        throw new InvalidArgumentException(
                            "Campul $field este prea lung."
                        );
                    }
                    break;

                case 'integer':
                    if (!is_int($value)) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa fie numar intreg."
                        );
                    }
                    break;

                case 'number':
                    if (!is_int($value) && !is_float($value)) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa fie numeric."
                        );
                    }
                    break;

                case 'email':
                    if (!is_string($value) ||
                        !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        throw new InvalidArgumentException(
                            "Campul $field contine un email invalid."
                        );
                    }
                    break;

                case 'boolean':
                    if (!in_array(
                        $value,
                        [0, 1, true, false],
                        true
                    )) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa fie 0 sau 1."
                        );
                    }
                    break;

                case 'date':
                    $date = is_string($value)
                        ? DateTime::createFromFormat('!Y-m-d', $value)
                        : false;

                    if (!$date ||
                        $date->format('Y-m-d') !== $value) {
                        throw new InvalidArgumentException(
                            "Campul $field trebuie sa aiba formatul YYYY-MM-DD."
                        );
                    }
                    break;

                case 'enum':
                    if (!in_array(
                        $value,
                        $rule['values'],
                        true
                    )) {
                        throw new InvalidArgumentException(
                            "Valoare nepermisa pentru campul $field."
                        );
                    }
                    break;
            }

            if (in_array(
                $rule['type'] ?? '',
                ['integer', 'number'],
                true
            )) {
                if (isset($rule['min']) &&
                    $value < $rule['min']) {
                    throw new InvalidArgumentException(
                        "Campul $field trebuie sa fie minimum "
                        . $rule['min'] . "."
                    );
                }

                if (isset($rule['max']) &&
                    $value > $rule['max']) {
                    throw new InvalidArgumentException(
                        "Campul $field trebuie sa fie maximum "
                        . $rule['max'] . "."
                    );
                }
            }
        }
    }
}