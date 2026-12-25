Name : Anggana Dwi Maris Putra
Nim : 24010110023
Nomor Provinsi: 23 % 38 = 23 + 1 = 24
Provinsi = Kalimantan Utara
## Tugas 1 & 2
### Endpoint City
 Method | URL | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota (paginasi 10, urut `code`) |
| GET | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi |
| GET | `/api/cities/{city}` | Detail kota beserta `province` |
| POST | `/api/cities` | Tambah kota |
| PUT / PATCH | `/api/cities/{city}` | Ubah kota (`PUT` lengkap, `PATCH` sebagian) |
| DELETE | `/api/cities/{city}` | Hapus kota (soft delete, `409` jika punya kecamatan) |
### Endpoint District
| Method | URL | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan (paginasi 10, urut `code`) |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota |
| GET | `/api/districts/{district}` | Detail kecamatan beserta `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT / PATCH | `/api/districts/{district}` | Ubah kecamatan (`PUT` lengkap, `PATCH` sebagian) |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) |

## Tugas 3 — Otorisasi Role & Restore Data Wilayah

### Tabel Hak Akses Role

| Aksi / Endpoint | `user` | `operator` | `admin` |
| :--- | :---: | :---: | :---: |
| `GET` semua data (`provinces`, `cities`, `districts`, nested) | Ya | Ya | Ya |
| `POST`, `PUT`, `PATCH`, `DELETE` pada `provinces` | Tidak (`403`) | Tidak (`403`) | Ya |
| `POST`, `PUT`, `PATCH`, `DELETE` pada `cities` dan `districts` | Tidak (`403`) | Ya | Ya |
| `POST /api/cities/{id}/restore` | Tidak (`403`) | Tidak (`403`) | Ya |
| `POST /api/districts/{id}/restore` | Tidak (`403`) | Tidak (`403`) | Ya |

## Contoh Response
#### http://127.0.0.1:8000/api/cities/7/restore

```json
{
    "data": {
        "id": 7,
        "province_id": 5,
        "code": "99999",
        "name": "testing",
        "created_at": "2026-12-25T14:19:40.000000Z",
        "updated_at": "2026-12-25T14:20:21.000000Z",
        "deleted_at": null
    }
}
```
#### http://127.0.0.1:8000/api/cities/7/restore

``` json
{
    "message": "Province is Deleted"
}
```