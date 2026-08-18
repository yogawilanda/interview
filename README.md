# Courier Management API

Backend API untuk pengelolaan data kurir (Courier) berbasis Laravel yang dilengkapi dengan fitur pencarian multi-kata, *filtering level*, *sorting*, *pagination*, serta pengujian otomatis (*Feature Tests*).

## Tech Stack
- **Framework:** Laravel
- **Database:** MySQL / SQLite
- **Testing:** PHPUnit / Laravel Testing

## Fitur Utama
1. **CRUD Kurir:** Create, Read, Update, Delete data kurir dengan validasi input yang ketat.
2. **Pagination & Sorting:** Menampilkan data kurir secara paginasi (default urut berdasarkan nama, bisa dioverride berdasarkan tanggal pendaftaran).
3. **Advanced Search:** Pencarian nama kurir (mendukung pencarian multi-kata, misal: `budi agung` bisa mencocokkan `Budiono Hadi Agung`).
4. **Level Filtering:** Filter kurir berdasarkan level tertentu (`?level=2,3`).

---

## Cara Instalasi & Menjalankan Project

**1. Clone repository ini:**
```bash
git clone https://github.com/yogawilanda/interview.git
cd interview
2. Install dependencies:Bashcomposer install
3. Setup Environment:Bashcp .env.example .env
php artisan key:generate
4. Jalankan Migrasi:Bashphp artisan migrate
Menjalankan Unit & Feature TestBashphp artisan test
Daftar Endpoint APIMethodEndpointDeskripsiGET/api/couriersMenampilkan daftar kurir (Mendukung ?search=, ?level=, ?sort_by=, ?sort_order=)POST/api/couriersMenambah data kurir baruGET/api/couriers/{id}Menampilkan detail kurir berdasarkan IDPUT/api/couriers/{id}Mengubah data kurirDELETE/api/couriers/{id}Menghapus data kurir
