<?php

namespace App\Validators;

use App\ValueObject\ObjectInterface;

abstract class Validator
{
    protected bool $validated = false;
    protected array $errors = [];

    /**
     * @return array<array-key,Closure(string $value): ?Invalid>
     */
    protected abstract function rules(): array;

    public function validate(array $data): bool
    {
        $this->validated = false;

        $this->errors = [];
        foreach ($this->rules() as $key => $rule) {
            $test = $rule($data[$key] ?? null);
            if ($test !== null) {
                $this->errors[$test->field][] = $test;
            }
        }

        $this->validated = true;

        return empty($this->errors);
    }

    /**
     * @return array<array-key,Invalid>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * @return array<array-key,string[]>
     */
    public function toArray(): array
    {
        $output = [];
        foreach ($this->errors as $field => $errors) {
            $output[$field] = array_map(static fn(Invalid $error) => $error->reason, $errors);
        }

        return $output;
    }

    public abstract function toObject(array $data): ObjectInterface;
}
