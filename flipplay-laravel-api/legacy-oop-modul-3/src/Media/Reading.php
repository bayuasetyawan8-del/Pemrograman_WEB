<?php

namespace FlipPlay\Media;

class Reading extends Media
{
    private string $readingType;
    private int $totalPages;
    private int $volume;

    public function __construct(
        string $id,
        string $title,
        string $genre,
        string $readingType,
        int $totalPages,
        int $volume
    ) {
        parent::__construct($id, $title, $genre);
        $this->readingType = $readingType;
        $this->totalPages = $totalPages;
        $this->volume = $volume;
    }

    public function getType(): string
    {
        return 'Digital Reading';
    }

    public function getDetails(): string
    {
        return $this->getBaseInfo()
            . "\nJenis bacaan: {$this->readingType}"
            . "\nJumlah halaman: {$this->totalPages}"
            . "\nVolume: {$this->volume}";
    }
}
