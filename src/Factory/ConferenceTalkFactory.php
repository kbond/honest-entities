<?php

namespace App\Factory;

use App\Entity\ConferenceTalk;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<ConferenceTalk>
 */
final class ConferenceTalkFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return ConferenceTalk::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->words(),
        ];
    }
}
