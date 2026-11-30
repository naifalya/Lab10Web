<?php
// Latihan 1
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$m1 = new Mahasiswa("312510193", "Naifah Alya Kamilah", "Teknik Informatika");
$m2 = new Mahasiswa("312510191", "Febryvia Rachmatania", "Sistem Informasi");
$m3 = new Mahasiswa("312510207", "Azizah Deya Aqsa", "Teknik Industri");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Hanya object $m2 yang diubah
$m2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah ubah ProgramStudi() pada mahasiswa kedua saja</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
