<?php

// ==========================================
// BAGIAN 1 & 2: Class, Constructor, & Encapsulation
// ==========================================
class User {
    // Encapsulation: Property diatur menjadi private agar tidak bisa diakses langsung
    private $nama;
    private $email;

    // Bagian 1: Constructor untuk mengisi nilai saat object dibuat
    public function __construct($nama, $email) {
        $this->nama = $nama;
        $this->email = $email;
    }

    // Bagian 2: Method Setter dan Getter
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getEmail() {
        return $this->email;
    }

    // Method default untuk menunjukkan perilaku (bisa di-override oleh class turunan)
    public function getPerilaku() {
        return "Pengguna sistem umum.";
    }
}


// ==========================================
// BAGIAN 3: Inheritance (Pewarisan)
// ==========================================

// 1. Class Mahasiswa turunan dari User
class Mahasiswa extends User {
    private $nim;

    public function __construct($nama, $email, $nim) {
        // Memanggil constructor parent
        parent::__construct($nama, $email);
        $this->nim = $nim;
    }

    public function getNim() {
        return $this->nim;
    }

    // Menunjukkan perilaku berbeda sesuai role
    public function getPerilaku() {
        return "Mahasiswa: Mengikuti perkuliahan, mengerjakan tugas, dan melihat nilai.";
    }
}

// 2. Class Dosen turunan dari User
class Dosen extends User {
    private $nidn;

    public function __construct($nama, $email, $nidn) {
        // Memanggil constructor parent
        parent::__construct($nama, $email);
        $this->nidn = $nidn;
    }

    public function getNidn() {
        return $this->nidn;
    }

    // Menunjukkan perilaku berbeda sesuai role
    public function getPerilaku() {
        return "Dosen: Mengajar kelas, membuat tugas, dan memberikan nilai.";
    }
}

// 3. Class Admin turunan dari User (Berdasarkan deskripsi teks)
class Admin extends User {
    
    public function __construct($nama, $email) {
        // Memanggil constructor parent (Admin tidak punya ID khusus dalam contoh ini)
        parent::__construct($nama, $email);
    }

    // Menunjukkan perilaku berbeda sesuai role
    public function getPerilaku() {
        return "Admin: Mengelola data sistem, mengatur jadwal, dan menambah pengguna.";
    }
}


// ==========================================
// PENGUJIAN: Membuat Object dan Menampilkan Data
// ==========================================

// Membuat object untuk masing-masing role
$mahasiswa1 = new Mahasiswa("Budi Santoso", "budi@mahasiswa.kampus.id", "20231001");
$dosen1 = new Dosen("Dr. Siti Aminah", "siti@dosen.kampus.id", "0011223344");
$admin1 = new Admin("Andi Sistem", "admin@kampus.id");

// Menampilkan data menggunakan Getter
echo "=== DATA MAHASISWA ===\n";
echo "Nama     : " . $mahasiswa1->getNama() . "\n";
echo "Email    : " . $mahasiswa1->getEmail() . "\n";
echo "NIM      : " . $mahasiswa1->getNim() . "\n";
echo "Perilaku : " . $mahasiswa1->getPerilaku() . "\n\n";

echo "=== DATA DOSEN ===\n";
echo "Nama     : " . $dosen1->getNama() . "\n";
echo "Email    : " . $dosen1->getEmail() . "\n";
echo "NIDN     : " . $dosen1->getNidn() . "\n";
echo "Perilaku : " . $dosen1->getPerilaku() . "\n\n";

echo "=== DATA ADMIN ===\n";
echo "Nama     : " . $admin1->getNama() . "\n";
echo "Email    : " . $admin1->getEmail() . "\n";
echo "Perilaku : " . $admin1->getPerilaku() . "\n";

?>
