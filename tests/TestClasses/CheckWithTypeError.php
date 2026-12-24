<?php

namespace Spatie\Health\Tests\TestClasses;

use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use TypeError;

class CheckWithTypeError extends Check
{
    public function run(): Result
    {
        throw new TypeError('This check will always throw a type error');
    }
}
