<?php

namespace Modules\Compound\Enums;

use App\Enums\Concerns\IsPermission;

enum CompoundPermission: string
{
    use IsPermission;

    case View = 'view compounds';
    case Create = 'create compounds';
    case Edit = 'edit compounds';
    case Delete = 'delete compounds';
    case ViewDevelopers = 'view developers';
    case CreateDevelopers = 'create developers';
    case EditDevelopers = 'edit developers';
    case DeleteDevelopers = 'delete developers';
}
