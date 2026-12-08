<?php

require_once 'repository.php';

function input(string $pesan): string
{
    echo $pesan;
    return trim(fgets(STDIN));
}

function tampilkanMenu(): void
{
    echo "\n=== CRUD DATA MAHASISWA ===\n";
    echo "1. Tambah data\n";
    echo "2. Lihat semua data\n";
    echo "3. Ubah data\n";
    echo "4. Hapus data\n";
    echo "0. Keluar\n";
}

$repo = new MahasiswaRepository();

while (true) {
    tampilkanMenu();
    $pilihan = input("Pilih menu: ");

    switch ($pilihan) {
        case "1":
            $nim = input("NIM: ");
            $nama = input("Nama: ");
            $jurusan = input("Jurusan: ");
            try {
                echo $repo->create(new Mahasiswa($nim, $nama, $jurusan))
                    ? "Data berhasil ditambahkan.\n"
                    : "NIM sudah ada.\n";
            } catch (InvalidArgumentException $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;

        case "2":
            $data = $repo->readAll();
            if (empty($data)) {
                echo "Belum ada data.\n";
            }
            foreach ($data as $m) {
                echo $m->info() . "\n";
            }
            break;

        case "3":
            $nim = input("NIM yang diubah: ");
            $nama = input("Nama baru (kosongkan jika tidak diubah): ");
            $jurusan = input("Jurusan baru (kosongkan jika tidak diubah): ");
            echo $repo->update($nim, $nama, $jurusan)
                ? "Berhasil diubah.\n"
                : "NIM tidak ditemukan.\n";
            break;

        case "4":
            $nim = input("NIM yang dihapus: ");
            echo $repo->delete($nim)
                ? "Berhasil dihapus.\n"
                : "NIM tidak ditemukan.\n";
            break;

        case "0":
            echo "Selesai.\n";
            exit;

        default:
            echo "Pilihan tidak valid.\n";
    }
}