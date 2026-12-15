<?php

declare(strict_types=1);

namespace Patchlevel\ODM\Tests\Unit\Fixtures;

use Patchlevel\ODM\Attribute\DiscriminatorMap;
use Patchlevel\ODM\Attribute\Document;
use Patchlevel\ODM\Attribute\Id;

#[Document('animals')]
#[DiscriminatorMap([
    'animal' => Animal::class,
    'dog' => Dog::class,
    'puppy' => Dog::class,
])]
readonly class Animal
{
    public function __construct(
        #[Id]
        public string $id,
    ) {
    }
}
