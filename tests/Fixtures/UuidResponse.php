<?php

namespace LaraZeus\Bolt\Tests\Fixtures;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use LaraZeus\Bolt\Models\Response;

class UuidResponse extends Response
{
    use HasUuids;

    public function getTable()
    {
        return 'bolt_uuid_responses';
    }

    public function getForeignKey(): string
    {
        return 'response_id';
    }

    public $incrementing = false;

    protected $keyType = 'string';
}
