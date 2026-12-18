<?php

namespace CbxTaxonomyScoped\Illuminate\Support;

use CbxTaxonomyScoped\Carbon\Carbon as BaseCarbon;
use CbxTaxonomyScoped\Carbon\CarbonImmutable as BaseCarbonImmutable;
use CbxTaxonomyScoped\Illuminate\Support\Traits\Conditionable;
use CbxTaxonomyScoped\Illuminate\Support\Traits\Dumpable;
use CbxTaxonomyScoped\Ramsey\Uuid\Uuid;
use CbxTaxonomyScoped\Symfony\Component\Uid\Ulid;
class Carbon extends BaseCarbon
{
    use Conditionable, Dumpable;
    /**
     * {@inheritdoc}
     */
    public static function setTestNow(mixed $testNow = null): void
    {
        BaseCarbon::setTestNow($testNow);
        BaseCarbonImmutable::setTestNow($testNow);
    }
    /**
     * Create a Carbon instance from a given ordered UUID or ULID.
     */
    public static function createFromId(Uuid|Ulid|string $id): static
    {
        if (is_string($id)) {
            $id = Ulid::isValid($id) ? Ulid::fromString($id) : Uuid::fromString($id);
        }
        return static::createFromInterface($id->getDateTime());
    }
}
