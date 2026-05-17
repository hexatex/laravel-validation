<?php

namespace Hexatex\LaravelValidation\Tests\Unit\Rules;

use Hexatex\LaravelValidation\Rules\MorphIdExists;
use Hexatex\LaravelValidation\Tests\TestCase;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModel;
use Hexatex\LaravelValidation\Tests\TestObjects\TestModelManager;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\DatabaseManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use \Mockery;

class MorphIdExistsTest extends TestCase
{
    public function testInvoke_doesNotExist()
    {
        $this->testInvoke(exists: false);
    }

    public function testInvoke(bool $exists = true)
    {
        // Arrange
        $formRequest = Mockery::mock(FormRequest::class)->makePartial();
        TestModelManager::register(TestModel::class);
        $rule = new MorphIdExists(TestModelManager::class);

        $originalRequest = request();
        $this->app->instance('request', $formRequest); // The original request should be re-instanced at the end of this method. Not sure if this is needed but it is not recommended to instance a mocked request.

        $databaseManager = Mockery::mock(DatabaseManager::class);
        $this->app->instance('db', $databaseManager);

        $validId = 'test-id';
        $fail = function (string $error) use (&$errorMessage) {
            $errorMessage = $error;
        };

        $builder = Mockery::mock(Builder::class);

        // Act
        $formRequest
            ->shouldReceive('input')
            ->once()
            ->with('attribute_name.morph_class')
            ->andReturn('test-model');

        $databaseManager
            ->shouldReceive('table')
            ->once()
            ->with('test_models')
            ->andReturn($builder);

        $builder
            ->shouldReceive('where')
            ->once()
            ->with('id', $validId)
            ->andReturnSelf();

        $builder
            ->shouldReceive('doesntExist')
            ->once()
            ->andReturn(!$exists);

        $rule->__invoke('attribute_name.id', $validId, $fail);

        // Assert
        if ($exists) {
            $this->assertNull($errorMessage);
        } else {
            $this->assertEquals('The :attribute does not exist.', $errorMessage);
        }

        $this->app->instance('request', $originalRequest); // re-instance the original request, see above.
    }
}
