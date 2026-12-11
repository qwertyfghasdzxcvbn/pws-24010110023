Name : Anggana Dwi Maris Putra
Nim : 24010110023
Nomor Provinsi: 23 % 38 = 23 + 1 = 24
Provinsi = Kalimantan Utara
## Endpoint City
 Method | URL | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota (paginasi 10, urut `code`) |
| GET | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi |
| GET | `/api/cities/{city}` | Detail kota beserta `province` |
| POST | `/api/cities` | Tambah kota |
| PUT / PATCH | `/api/cities/{city}` | Ubah kota (`PUT` lengkap, `PATCH` sebagian) |
| DELETE | `/api/cities/{city}` | Hapus kota (soft delete, `409` jika punya kecamatan) |
## Endpoint District
| Method | URL | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan (paginasi 10, urut `code`) |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota |
| GET | `/api/districts/{district}` | Detail kecamatan beserta `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT / PATCH | `/api/districts/{district}` | Ubah kecamatan (`PUT` lengkap, `PATCH` sebagian) |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) |