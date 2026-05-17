<?php

namespace Hexatex\LaravelValidation\RuleHandlers;

use Hexatex\LaravelMisc\FormRequest;

abstract class TypeRuleHandler
{
    protected string $appendNamespace = 'type';

    public function merge(array $rules, ?string $morphClass): array
    {
        return array_merge($rules, $this->getAppended('rules', $morphClass));
    }

    public function mergeAttributes(array $attributes, ?string $morphClass): array
    {
        return array_merge($attributes, $this->getAppended('attributes', $morphClass));
    }

    public function mergeMessages(array $messages, ?string $morphClass): array
    {
        return array_merge($messages, $this->getAppended('messages', $morphClass));
    }

    /*
     * Protected Methods
     */
    protected function getAppended(string $method, ?string $morphClass): array
    {
        $typeRequest = $this->getTypeRequest($morphClass);

        return $this->appendNamespace($typeRequest->{$method}());
    }

    protected function appendNamespace(array $array)
    {
        $values = [];
        foreach ($array as $key => $value) {
            $values["{$this->appendNamespace}.{$key}"] = $value;
        }

        return $values;
    }

    /*
     * Abstract Methods
     */
    abstract protected function getTypeRequest(?string $morphClass): FormRequest;
}
