<?php

namespace FlipPlay\Media;

class Video extends Media
{
    private string $category;
    private string $duration;
    private string $resolution;

    public function __construct(
        string $id,
        string $title,
        string $genre,
        string $category,
        string $duration,
        string $resolution
    ) {
        parent::__construct($id, $title, $genre);
        $this->category = $category;
        $this->duration = $duration;
        $this->resolution = $resolution;
    }

    public function getType(): string
    {
        return 'Video';
    }

    public function getDetails(): string
    {
        return $this->getBaseInfo()
            . "\nKategori: {$this->category}"
            . "\nDurasi: {$this->duration}"
            . "\nResolusi: {$this->resolution}";
    }
}
