<?php

namespace Hexatex\LaravelValidation\Tests\TestObjects;

use Hexatex\LaravelMisc\FormRequest;

class TestTypeRequest extends FormRequest
{
    public function rules()
    {
        return [
            'test-field-1' => ['required', 'string', 'max:191'],
            'test-field-2' => ['nullable', 'string', 'max:191'],
        ];
    }

    public function attributes()
    {
        return [
            'test-field-1' => 'test-attribute-1',
            'test-field-2' => 'test-attribute-2',
        ];
    }

    public function messages()
    {
        return [
            'test-field-1.required' => 'test-field-1 required',
            'test-field-2.nullable' => 'test-field-2 nullable',
        ];
    }
}
