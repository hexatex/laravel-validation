<?php

namespace Hexatex\LaravelValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Foundation\Http\FormRequest;
use DB;

class MorphTypeAllowed implements InvokableRule
{
    public function __construct(protected string $implementationManager)
    {}

    public function __invoke($attribute, $type, $fail): void
    {
        if (!$this->implementationManager::exists($type)) {
            $fail('The :attribute type is not allowed.');
        }
    }
}
