<?php

namespace Tests\Unit\Validation\Rules;

use Hexatex\LaravelValidation\Rules\MorphTypeAllowed;
use Hexatex\LaravelValidation\Tests\TestCase;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModelManager;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModel;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\DatabaseManager;
use Illuminate\Validation\Rule;
use \Mockery;

class MorphTypeAllowedTest extends TestCase
{
    public function testInvoke_notAllowed()
    {
        $this->testInvoke(allowed: false);
    }

    public function testInvoke(bool $allowed = true)
    {
        // Arrange
        TestModelManager::register(TestModel::class);
        $rule = new MorphTypeAllowed(TestModelManager::class);

        $type = $allowed ? (new TestModel)->getMorphClass() : 'test-unknown-type';

        $fail = function (string $error) use (&$errorMessage) {
            $errorMessage = $error;
        };

        // Act
        $rule->__invoke('attribute_name', $type, $fail);

        // Assert
        if ($allowed) {
            $this->assertNull($errorMessage);
        } else {
            $this->assertEquals('The :attribute type is not allowed.', $errorMessage);
        }
    }
}
