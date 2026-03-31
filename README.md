# 🌐 Portofolio Website — Marza Hanaya Melodya Goga

Website portofolio pribadi yang menampilkan profil, keahlian, pengalaman, dan sertifikat secara dinamis menggunakan PHP dan MySQL.

---

## 📋 Daftar Isi

- [Tampilan Website](#-tampilan-website)
- [Fitur](#-fitur)
- [Teknologi](#-teknologi)
- [Struktur Proyek](#-struktur-proyek)
- [Database](#-database)
- [Cara Menjalankan](#-cara-menjalankan)
- [Penjelasan Kode](#-penjelasan-kode)

---

## 🖼️ Tampilan Website

### 🏠 Home
![Tampilan Home](https://github.com/user-attachments/assets/86500893-ac28-49a8-871c-e94ea71eca8f)

### 👩‍💻 About & Experience
![Tampilan About & Experience](https://github.com/user-attachments/assets/59e9e311-bb93-4dce-9f5b-57dc71550830)

### 🏆 Certificates
![Tampilan Certificates](https://github.com/user-attachments/assets/769dc1aa-b707-4979-8bb4-39f3ef19953f)

---

## ✨ Fitur

| Fitur | Deskripsi |
|---|---|
| 🏠 **Home** | Menampilkan foto profil, nama, dan deskripsi singkat dari database |
| 👤 **About Me** | Informasi diri dan skill dalam bentuk progress bar dinamis |
| 💼 **Experience** | Daftar pengalaman yang ditampilkan secara list dari database |
| 🏆 **Certificates** | Galeri sertifikat berbentuk card dengan gambar dan deskripsi |
| 📱 **Responsif** | Tampilan menyesuaikan layar di berbagai perangkat |

---

## 🛠️ Teknologi

| Teknologi | Fungsi |
|---|---|
| ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white) | Backend & koneksi database |
| ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white) | Penyimpanan data profil, skill, experience, dan sertifikat |
| ![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat&logo=bootstrap&logoColor=white) | Layout responsif dan komponen UI |
| ![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white) | Struktur halaman web |
| ![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white) | Styling dan desain tampilan |

---

## 📁 Struktur Proyek

```
MinPro1PBW/
├── index.php         # Halaman utama portofolio
├── koneksi.php       # Konfigurasi koneksi database
├── style.css         # Custom styling
└── img/
    ├── profil.jpeg   # Foto profil
    ├── sertif1.png   # Gambar sertifikat
    ├── sertif2.png
    └── ...
```

---

## 🗄️ Database

Nama database: `portofolio_db`

### Tabel `profil`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `nama` | VARCHAR | Nama lengkap |
| `deskripsi` | TEXT | Deskripsi singkat |
| `foto` | VARCHAR | Path foto profil |

### Tabel `skills`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `nama` | VARCHAR | Nama skill |
| `level` | INT | Level kemampuan (0–100) |

### Tabel `experience`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `deskripsi` | TEXT | Deskripsi pengalaman |

### Tabel `certificates`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `judul` | VARCHAR | Judul sertifikat |
| `deskripsi` | TEXT | Deskripsi sertifikat |
| `gambar` | VARCHAR | Path gambar sertifikat |

---

## 🚀 Cara Menjalankan

1. **Clone repositori ini**
   ```bash
   git clone https://github.com/username/Minpro2PBW.git
   ```

2. **Pindahkan folder ke direktori server lokal**
   ```
   htdocs/Minpro2PBW/   ← untuk XAMPP
   www/Minpro2PBW/      ← untuk WAMP/Laragon
   ```

3. **Buat database MySQL**
   - Buka `phpMyAdmin`
   - Buat database baru bernama `portofolio_db`
   - Import atau buat tabel sesuai struktur di atas

4. **Sesuaikan konfigurasi koneksi** di `koneksi.php` jika diperlukan
   ```php
   $conn = mysqli_connect("localhost", "root", "", "portofolio_db");
   ```

5. **Jalankan di browser**
   ```
   http://localhost/Minpro2PBW/
   ```

---

## 📝 Penjelasan Kode

### `koneksi.php`
File ini bertugas menghubungkan aplikasi ke database MySQL menggunakan `mysqli_connect()`. Jika koneksi gagal, akan muncul pesan error otomatis.

### `index.php`
File utama yang membangun seluruh tampilan halaman. Terdiri dari beberapa section:

- **Navbar** — Dibuat dengan Bootstrap, mendukung tampilan mobile dengan tombol *hamburger*.
- **Home** — Mengambil data foto, nama, dan deskripsi dari tabel `profil` dan menampilkannya di tengah halaman.
- **About Me** — Menampilkan informasi diri serta skill dalam bentuk progress bar. Level skill diambil langsung dari kolom `level` di tabel `skills`.
- **Experience** — Menampilkan daftar pengalaman dalam `list-group` Bootstrap, diambil dari tabel `experience`.
- **Certificates** — Menampilkan sertifikat dalam bentuk card grid 3 kolom. Setiap card berisi gambar, judul, dan deskripsi sertifikat dari tabel `certificates`.

### `style.css`
Mengatur tampilan custom di luar Bootstrap, termasuk:
- Desain section **Home** dengan gradient biru gelap dan foto profil berbentuk lingkaran
- Efek hover pada card sertifikat
- Responsivitas tambahan untuk layar kecil

---

## 👩‍💻 Developer

**Marza Hanaya Melodya Goga**  
Mahasiswi Sistem Informasi — Universitas Mulawarman

---

> *Website ini dibuat sebagai Mini Project mata kuliah Pemrograman Berbasis Web (PBW)*
