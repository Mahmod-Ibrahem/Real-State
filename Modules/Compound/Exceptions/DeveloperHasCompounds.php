<?php

namespace Modules\Compound\Exceptions;

use App\Exceptions\BusinessRuleException;

final class DeveloperHasCompounds extends BusinessRuleException
{
    public static function make(): self
    {
        return new self(__('This developer still has compounds. Move or delete them first.'));
    }
}
