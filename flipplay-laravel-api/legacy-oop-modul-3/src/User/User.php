<?php

namespace FlipPlay\User;

use FlipPlay\Media\Media;

class User
{
    private string $id;
    private string $name;

    /** @var Media[] */
    private array $collection = [];

    public function __construct(string $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /** Menambahkan media ke koleksi pribadi pengguna. */
    public function addToCollection(Media $media): bool
    {
        foreach ($this->collection as $item) {
            if ($item->getId() === $media->getId()) {
                return false;
            }
        }

        $this->collection[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return $this->collection;
    }
}
