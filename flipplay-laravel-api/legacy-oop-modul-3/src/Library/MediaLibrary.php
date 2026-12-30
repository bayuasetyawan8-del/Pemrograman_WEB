<?php

namespace FlipPlay\Library;

use FlipPlay\Media\Media;

class MediaLibrary
{
    /** @var Media[] */
    private array $mediaItems = [];

    public function __construct()
    {
        // Library dimulai dalam keadaan kosong.
    }

    /**
     * Menambahkan media. ID harus unik agar media tidak tercatat ganda.
     */
    public function addMedia(Media $media): bool
    {
        if ($this->findById($media->getId()) !== null) {
            return false;
        }

        $this->mediaItems[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getAllMedia(): array
    {
        return $this->mediaItems;
    }

    /** @return Media[] */
    public function searchByTitle(string $keyword): array
    {
        $results = [];

        foreach ($this->mediaItems as $media) {
            if (stripos($media->getTitle(), $keyword) !== false) {
                $results[] = $media;
            }
        }

        return $results;
    }

    public function findById(string $id): ?Media
    {
        foreach ($this->mediaItems as $media) {
            if ($media->getId() === $id) {
                return $media;
            }
        }

        return null;
    }

    public function getTotalMedia(): int
    {
        return count($this->mediaItems);
    }
}
