<?php

require_once 'models.php';

interface RepositoryInterface                 // Interface
{
    public function create(Mahasiswa $mhs): bool;
    public function readAll(): array;
    public function readOne(string $nim): ?Mahasiswa;
    public function update(string $nim, string $nama, string $jurusan): bool;
    public function delete(string $nim): bool;
}

class MahasiswaRepository implements RepositoryInterface
{
    private array $data = [];

    public function create(Mahasiswa $mhs): bool
    {
        if (isset($this->data[$mhs->getNim()])) {
            return false;
        }
        $this->data[$mhs->getNim()] = $mhs;
        return true;
    }

    public function readAll(): array
    {
        return array_values($this->data);
    }

    public function readOne(string $nim): ?Mahasiswa
    {
        return $this->data[$nim] ?? null;
    }

    public function update(string $nim, string $nama, string $jurusan): bool
    {
        $mhs = $this->readOne($nim);
        if ($mhs === null) {
            return false;
        }
        if ($nama !== '') {
            $mhs->setNama($nama);
        }
        if ($jurusan !== '') {
            $mhs->setJurusan($jurusan);
        }
        return true;
    }

    public function delete(string $nim): bool
    {
        if (!isset($this->data[$nim])) {
            return false;
        }
        unset($this->data[$nim]);
        return true;
    }
}