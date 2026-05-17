<?php

namespace Hexatex\LaravelValidation\Tests\TestObjects;

use Hexatex\LaravelValidation\RuleHandlers\TypeRuleHandler;
use Hexatex\LaravelMisc\FormRequest;
use \Mockery;

class TestTypeRuleHandler extends TypeRuleHandler
{
    protected string $appendNamespace = 'test-type';

    /*
     * Protected Methods
     */
    protected function getTypeRequest(?string $morphClass): FormRequest
    {
        return Mockery::mock(TestTypeRequest::class)->makePartial();
    }
}
