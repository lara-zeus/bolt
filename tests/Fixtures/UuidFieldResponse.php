<?php

namespace LaraZeus\Bolt\Tests\Fixtures;

use LaraZeus\Bolt\Models\FieldResponse;

class UuidFieldResponse extends FieldResponse
{
    public function getTable()
    {
        return 'bolt_uuid_field_responses';
    }
}
