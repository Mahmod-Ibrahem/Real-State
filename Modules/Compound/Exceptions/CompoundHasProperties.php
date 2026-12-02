<?php

namespace Modules\Compound\Exceptions;

use App\Exceptions\BusinessRuleException;

final class CompoundHasProperties extends BusinessRuleException
{
    public static function make(): self
    {
        return new self(__('This compound still has properties. Move or delete them first.'));
    }
}
