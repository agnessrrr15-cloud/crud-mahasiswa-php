<?php

abstract class Orang                          
{
    protected string $nama;

    public function __construct(string $nama)
    {
        $this->setNama($nama);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void   // Encapsulation + validasi
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException("Nama tidak boleh kosong");
        }
        $this->nama = trim($nama);
    }

    abstract public function info(): string;
}

class Mahasiswa extends Orang                 // Inheritance
{
    private string $nim;                      // private
    private string $jurusan;

    public function __construct(string $nim, string $nama, string $jurusan)
    {
        parent::__construct($nama);
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getJurusan(): string
    {
        return $this->jurusan;
    }

    public function setJurusan(string $jurusan): void
    {
        $this->jurusan = $jurusan;
    }

    public function info(): string            // Polymorphism (override)
    {
        return "{$this->nim} | {$this->nama} | {$this->jurusan}";
    }
}