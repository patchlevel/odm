<?php

declare(strict_types=1);

namespace Patchlevel\ODM\Tests\Unit\Fixtures;

final readonly class Dog extends Animal
{
    public function __construct(string $id, public string $breed)
    {
        parent::__construct($id);
    }
}
