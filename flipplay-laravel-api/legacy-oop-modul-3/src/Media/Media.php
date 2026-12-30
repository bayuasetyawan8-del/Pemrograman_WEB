<?php

namespace FlipPlay\Media;

/**
 * Class dasar untuk seluruh media yang tersedia di FlipPlay.
 * Video dan Reading mewarisi atribut serta perilaku umum dari class ini.
 */
abstract class Media
{
    private string $id;
    private string $title;
    private string $genre;

    public function __construct(string $id, string $title, string $genre)
    {
        $this->id = $id;
        $this->title = $title;
        $this->genre = $genre;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    /** Mengembalikan jenis media secara umum. */
    abstract public function getType(): string;

    /** Mengembalikan informasi khusus sesuai jenis media. */
    abstract public function getDetails(): string;

    /**
     * Helper protected agar dapat digunakan oleh class turunan,
     * tetapi tidak dapat dipanggil langsung dari luar class.
     */
    protected function getBaseInfo(): string
    {
        return "ID: {$this->id}\nJudul: {$this->title}\nGenre: {$this->genre}";
    }
}
