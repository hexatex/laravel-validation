<?php

namespace Hexatex\LaravelValidation\Tests\Unit\Rules;

use Hexatex\LaravelValidation\Rules\MorphIdExists;
use Hexatex\LaravelValidation\Tests\TestCase;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModel;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModelManager;
use Hexatex\LaravelValidation\Tests\TestObjects\TestTypeRuleHandler;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\DatabaseManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use \Mockery;

class TypeRuleHandlerTest extends TestCase
{
    public function testMerge()
    {
        // Arrange
        $originalRules = [
            'test-field-original' => ['required', 'string', 'min:1', 'max:191'],
        ];

        $expectedRules = array_merge($originalRules, [
            'test-type.test-field-1' => ['required', 'string', 'max:191'],
            'test-type.test-field-2' => ['nullable', 'string', 'max:191'],
        ]);

        // Act
        $handler = new TestTypeRuleHandler;
        $result = $handler->merge($originalRules, 'test-morph-class');

        // Assert
        $this->assertEquals($result, $expectedRules);
    }

    public function testMergeAttributes()
    {
        // Arrange
        $originalAttributes = [
            'test-field-original' => 'test-attribute-original',
        ];

        $expectedAttributes = array_merge($originalAttributes, [
            'test-type.test-field-1' => 'test-attribute-1',
            'test-type.test-field-2' => 'test-attribute-2',
        ]);

        // Act
        $handler = new TestTypeRuleHandler;
        $result = $handler->mergeAttributes($originalAttributes, 'test-morph-class');

        // Assert
        $this->assertEquals($result, $expectedAttributes);
    }

    public function testMergeMessages()
    {
        // Arrange
        $originalMessages = [
            'test-field-original.required' => 'test-field-original required',
        ];

        $expectedMessages = array_merge($originalMessages, [
            'test-type.test-field-1.required' => 'test-field-1 required',
            'test-type.test-field-2.nullable' => 'test-field-2 nullable',
        ]);

        // Act
        $handler = new TestTypeRuleHandler;
        $result = $handler->mergeMessages($originalMessages, 'test-morph-class');

        // Assert
        $this->assertEquals($result, $expectedMessages);
    }
}
