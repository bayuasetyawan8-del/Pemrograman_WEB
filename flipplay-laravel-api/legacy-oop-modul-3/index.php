<?php

/**
 * Entry point simulasi backend FlipPlay.
 * Jalankan dari terminal dengan: php index.php
 */

spl_autoload_register(function (string $className): void {
    $prefix = 'FlipPlay\\';
    $baseDirectory = __DIR__ . '/src/';

    if (strncmp($className, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $filePath = $baseDirectory . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($filePath)) {
        require_once $filePath;
    }
});

use FlipPlay\Library\MediaLibrary;
use FlipPlay\Media\Media;
use FlipPlay\Media\Reading;
use FlipPlay\Media\Video;
use FlipPlay\User\User;

function readInput(string $prompt): string
{
    echo $prompt;
    $input = fgets(STDIN);

    return $input === false ? '' : trim($input);
}

function readPositiveInteger(string $prompt): int
{
    while (true) {
        $value = readInput($prompt);
        $number = filter_var($value, FILTER_VALIDATE_INT);

        if ($number !== false && $number > 0) {
            return $number;
        }

        echo "Masukkan angka bulat yang lebih besar dari 0.\n";
    }
}

/** @param Media[] $items */
function displayMediaList(array $items): void
{
    if (count($items) === 0) {
        echo "Belum ada media yang ditemukan.\n";
        return;
    }

    foreach ($items as $index => $media) {
        echo ($index + 1) . '. [' . $media->getId() . '] '
            . $media->getTitle() . ' | '
            . $media->getType() . ' | Genre: '
            . $media->getGenre() . "\n";
    }
}

function showMenu(): void
{
    echo "\n======================================\n";
    echo "       FLIPPLAY - BACKEND ENGINE\n";
    echo "======================================\n";
    echo "1. Tampilkan semua media di library\n";
    echo "2. Cari media berdasarkan judul\n";
    echo "3. Tampilkan detail media berdasarkan ID\n";
    echo "4. Tambahkan media baru ke library\n";
    echo "5. Tambahkan media ke koleksi pengguna\n";
    echo "6. Tampilkan koleksi pengguna\n";
    echo "0. Keluar\n";
    echo "--------------------------------------\n";
}

$library = new MediaLibrary();
$user = new User('USR001', 'Bayu');

// Data awal agar fitur pencarian dan daftar media dapat langsung dicoba.
$library->addMedia(new Video(
    'VID001', 'Frieren: Beyond Journey End', 'Fantasy', 'Anime', '24 menit', '1080p'
));
$library->addMedia(new Video(
    'VID002', 'The Silent Sea', 'Sci-Fi', 'Drama', '50 menit', '1080p'
));
$library->addMedia(new Reading(
    'REA001', 'One Piece', 'Adventure', 'Manga', 45, 1
));
$library->addMedia(new Reading(
    'REA002', 'The Beginning After The End', 'Fantasy', 'Light Novel', 320, 1
));

// Simulasi utama berjalan sampai pengguna memilih menu keluar.
while (true) {
    showMenu();
    $choice = readInput('Pilih menu: ');

    switch ($choice) {
        case '1':
            echo "\n--- DAFTAR MEDIA FLIPPLAY ---\n";
            displayMediaList($library->getAllMedia());
            echo "Total media: " . $library->getTotalMedia() . "\n";
            break;

        case '2':
            $keyword = readInput("Masukkan judul atau kata kunci: ");
            echo "\n--- HASIL PENCARIAN ---\n";
            displayMediaList($library->searchByTitle($keyword));
            break;

        case '3':
            $id = readInput("Masukkan ID media: ");
            $media = $library->findById($id);

            if ($media === null) {
                echo "Media dengan ID {$id} tidak ditemukan.\n";
            } else {
                echo "\n--- DETAIL MEDIA ---\n";
                echo $media->getDetails() . "\n";
            }
            break;

        case '4':
            echo "\n--- TAMBAH MEDIA BARU ---\n";
            echo "1. Video (Anime/Drama)\n";
            echo "2. Digital Reading (Manga/Light Novel)\n";
            $mediaChoice = readInput('Pilih jenis media: ');

            $id = readInput('ID media (harus unik): ');
            $title = readInput('Judul: ');
            $genre = readInput('Genre: ');

            if ($id === '' || $title === '' || $genre === '') {
                echo "ID, judul, dan genre tidak boleh kosong. Media tidak ditambahkan.\n";
                break;
            }

            if ($mediaChoice === '1') {
                $category = readInput('Kategori (Anime/Drama): ');
                $duration = readInput('Durasi (contoh: 24 menit): ');
                $resolution = readInput('Resolusi (contoh: 1080p): ');
                $newMedia = new Video($id, $title, $genre, $category, $duration, $resolution);
            } elseif ($mediaChoice === '2') {
                $readingType = readInput('Jenis bacaan (Manga/Light Novel): ');
                $totalPages = readPositiveInteger('Jumlah halaman: ');
                $volume = readPositiveInteger('Volume: ');
                $newMedia = new Reading($id, $title, $genre, $readingType, $totalPages, $volume);
            } else {
                echo "Pilihan jenis media tidak valid.\n";
                break;
            }

            if ($library->addMedia($newMedia)) {
                echo "Media berhasil ditambahkan ke library.\n";
            } else {
                echo "Gagal menambahkan media: ID tersebut sudah digunakan.\n";
            }
            break;

        case '5':
            $id = readInput("Masukkan ID media yang ingin ditambahkan ke koleksi: ");
            $media = $library->findById($id);

            if ($media === null) {
                echo "Media dengan ID {$id} tidak ditemukan di library.\n";
            } elseif ($user->addToCollection($media)) {
                echo "{$media->getTitle()} berhasil ditambahkan ke koleksi {$user->getName()}.\n";
            } else {
                echo "Media tersebut sudah ada di koleksi {$user->getName()}.\n";
            }
            break;

        case '6':
            echo "\n--- KOLEKSI PENGGUNA ---\n";
            echo 'Pengguna: ' . $user->getName() . ' (' . $user->getId() . ")\n";
            displayMediaList($user->getCollection());
            break;

        case '0':
            echo "Terima kasih telah menggunakan simulasi FlipPlay.\n";
            exit(0);

        default:
            echo "Pilihan tidak tersedia. Silakan pilih menu yang ada.\n";
            break;
    }

    echo "\n";
}
