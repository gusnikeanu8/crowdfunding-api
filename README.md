# Crowdfunding & Social Donation REST API

REST API berbasis **Laravel** untuk platform penggalangan dana dan donasi sosial dengan fitur manajemen kampanye, transaksi donasi aman (`DB::transaction`), pencairan dana (*withdrawal*), dan laporan transparansi publik.

## Fitur Utama
- **Autentikasi & Role-Based Access Control (Laravel Sanctum):** Mendukung peran `admin`, `fundraiser`, dan `donor`.
- **Manajemen Kampanye:** Pengajuan galang dana oleh `fundraiser` dan verifikasi kelayakan oleh `admin`.
- **Transaksi Donasi:** Mendukung donasi anonim maupun terdaftar, dengan validasi saldo dan status otomatis `completed` saat target tercapai.
- **Transparansi & Pencairan Dana:** Validasi batas penarikan agar tidak melebihi saldo tersisa serta endpoint publik untuk memantau riwayat penggunaan dana.

## Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone [https://github.com/username-kamu/crowdfunding-api.git](https://github.com/username-kamu/crowdfunding-api.git)
   cd crowdfunding-api