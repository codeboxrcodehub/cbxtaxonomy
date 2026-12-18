<?php

namespace CbxTaxonomyScoped\Illuminate\Database\Events;

use CbxTaxonomyScoped\Illuminate\Contracts\Database\Events\MigrationEvent as MigrationEventContract;
class DatabaseRefreshed implements MigrationEventContract
{
    /**
     * Create a new event instance.
     *
     * @param  string|null  $database
     * @param  bool  $seeding
     * @return void
     */
    public function __construct(public ?string $database = null, public bool $seeding = \false)
    {
        //
    }
}
