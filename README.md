# REST API Wilayah Indonesia (Province, City, dan District)

Project praktikum dan tugas mata kuliah **Pemrograman Web Service** menggunakan **Laravel 13** dan basis data **MariaDB/MySQL**.

## Identitas Mahasiswa
- **Nama:** Saskia Aulia Putri
- **NIM:** `24010110111` *(sesuaikan apabila berbeda)*

## Perhitungan Nomor Provinsi (Berdasarkan NIM)
Rumus penentuan provinsi:
$$\text{Nomor provinsi} = (\text{dua digit terakhir NIM} \bmod 38) + 1$$

Perhitungan untuk dua digit terakhir NIM **`11`**:
- $11 \bmod 38 = 11$
- $11 + 1 = \mathbf{12}$
- **Provinsi:** Jawa Barat
- **Kode Wilayah Kemendagri:** `32` (Kode singkatan di seeder: `JABAR`)

---

## Daftar Endpoint API

Semua endpoint menggunakan prefix `/api` dan header `Accept: application/json`.

### 1. Province (`/api/provinces`)
| Method | Endpoint | Keterangan | Status HTTP |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/provinces` | Menampilkan daftar provinsi (paginasi 10 per halaman) | `200` |
| `POST` | `/api/provinces` | Menambahkan data provinsi baru | `201`, `422` |
| `GET` | `/api/provinces/{province}` | Menampilkan detail provinsi | `200`, `404` |
| `PUT` | `/api/provinces/{province}` | Mengubah seluruh data provinsi (semua field wajib) | `200`, `404`, `422` |
| `PATCH` | `/api/provinces/{province}` | Mengubah sebagian data provinsi | `200`, `404`, `422` |
| `DELETE` | `/api/provinces/{province}` | Menghapus provinsi (*soft delete*; ditolak jika masih memiliki `cities`) | `204`, `404`, `409` |

### 2. City (`/api/cities`)
| Method | Endpoint | Keterangan | Status HTTP |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/cities` | Menampilkan daftar kota/kabupaten diurutkan berdasarkan `code` (paginasi 10 per halaman) | `200` |
| `GET` | `/api/provinces/{province}/cities` | Menampilkan daftar kota/kabupaten berdasarkan provinsi induk | `200`, `404` |
| `POST` | `/api/cities` | Menambahkan data kota/kabupaten baru | `201`, `422` |
| `GET` | `/api/cities/{city}` | Menampilkan detail kota/kabupaten beserta data induk (`province`) | `200`, `404` |
| `PUT` | `/api/cities/{city}` | Mengubah seluruh data kota/kabupaten (semua field wajib) | `200`, `404`, `422` |
| `PATCH` | `/api/cities/{city}` | Mengubah sebagian data kota/kabupaten | `200`, `404`, `422` |
| `DELETE` | `/api/cities/{city}` | Menghapus kota/kabupaten (*soft delete*; ditolak jika masih memiliki `districts`) | `204`, `404`, `409` |

### 3. District (`/api/districts`)
| Method | Endpoint | Keterangan | Status HTTP |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/districts` | Menampilkan daftar kecamatan diurutkan berdasarkan `code` (paginasi 10 per halaman) | `200` |
| `GET` | `/api/cities/{city}/districts` | Menampilkan daftar kecamatan berdasarkan kota/kabupaten induk | `200`, `404` |
| `POST` | `/api/districts` | Menambahkan data kecamatan baru | `201`, `422` |
| `GET` | `/api/districts/{district}` | Menampilkan detail kecamatan beserta data induk (`city`) | `200`, `404` |
| `PUT` | `/api/districts/{district}` | Mengubah seluruh data kecamatan (semua field wajib) | `200`, `404`, `422` |
| `PATCH` | `/api/districts/{district}` | Mengubah sebagian data kecamatan | `200`, `404`, `422` |
| `DELETE` | `/api/districts/{district}` | Menghapus kecamatan (*soft delete*) | `204`, `404` |

---

## Cara Menjalankan Project

1. Clone repository dan masuk ke direktori project:
   ```bash
   git clone https://github.com/saskiaauliaputri211-glitch/pws-24010110111.git
   cd pws-24010110111