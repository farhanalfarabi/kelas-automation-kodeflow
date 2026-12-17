# Alur Pendaftaran & Pembayaran — Kelas Automation (Kodeflow)

Dokumen ini menjelaskan perjalanan peserta dari awal mendaftar di website hingga pembayaran terkonfirmasi dan mendapatkan kode akses kelas secara otomatis.

---

## Gambaran Singkat Alur

```mermaid
flowchart TD
    A["1. Peserta isi formulir pendaftaran di website"] --> B["2. Sistem simpan data & buat tagihan Midtrans (Rp 100.000)"]
    B --> C["3. Sistem kirim link pembayaran ke WhatsApp peserta"]
    C --> D{"Pengiriman WhatsApp berhasil?"}
    D -- "Ya" --> E["Peserta cek WhatsApp & klik link pembayaran"]
    D -- "Gagal" --> F["Data dibatalkan otomatis agar peserta bisa daftar ulang"]
    E --> G["4. Peserta bayar via QRIS / Virtual Account / Kartu Kredit"]
    G --> H["5. Midtrans kirim konfirmasi otomatis ke sistem"]
    H --> I["6. Status tagihan & peserta diperbarui menjadi Lunas"]
    I --> J["7. Sistem buat Kode Akses 5 huruf & kirim ke WhatsApp peserta"]
```

---

## Langkah-Langkah Lengkap

### 1. Peserta Mengisi Formulir di Website
- Calon peserta membuka halaman pendaftaran dan mengisi **Nama Lengkap**, **Nomor WhatsApp**, dan **Email Aktif**.
- Sistem merapikan format data secara otomatis (misalnya mengubah nomor `0812...` menjadi `62812...` agar sesuai format WhatsApp).

### 2. Sistem Membuat Tagihan & Mengirim Link Pembayaran ke WhatsApp
- Setelah data peserta tersimpan, sistem langsung membuat link pembayaran resmi di **Midtrans** senilai **Rp 100.000** (berlaku selama **24 jam**).
- Sistem kemudian mengirimkan pesan WhatsApp otomatis ke nomor peserta yang berisi:
  - Link pembayaran resmi Midtrans
  - Nomor pesanan (*Order ID*) & total tagihan
  - Pilihan metode pembayaran (QRIS, Virtual Account Bank, dan Kartu Kredit)
- Di layar website, peserta langsung melihat konfirmasi bahwa link pembayaran sudah dikirim ke WhatsApp mereka.

### 3. Perlindungan Jika Pengiriman Link Gagal
- Jika terjadi gangguan saat membuat tagihan atau saat mengirim pesan WhatsApp (misalnya jaringan WhatsApp sedang bermasalah), sistem **otomatis membatalkan/menghapus data pendaftaran sementara tersebut**.
- Tujuannya agar data tidak nyangkut, sehingga peserta bisa langsung mencoba mendaftar ulang tanpa terkena pesan "nomor/email sudah terdaftar".

### 4. Bagaimana Jika Peserta Sudah Pernah Daftar Tapi Link Pembayarannya Kedaluwarsa?
- Link pembayaran berlaku selama 24 jam.
- Jika peserta belum sempat membayar sampai melewati 24 jam, lalu mencoba mendaftar lagi menggunakan **Nomor WhatsApp dan Email yang sama**:
  - Sistem mengenali bahwa peserta tersebut belum lunas dan link lamanya sudah mati.
  - Sistem langsung membuatkan **link pembayaran baru** dan menampilkan tombol **"Lanjutkan Pembayaran"** langsung di website (tanpa perlu mengirim ulang pesan WhatsApp).
- Jika peserta **sudah lunas** atau link lamanya **masih aktif**, sistem akan menolak pendaftaran ulang agar tidak terjadi pembayaran ganda.

### 5. Peserta Melakukan Pembayaran
- Peserta membuka link Midtrans dan menyelesaikan pembayaran melalui QRIS (GoPay, OVO, ShopeePay, BCA, dll.), Virtual Account, atau Kartu Kredit.

### 6. Konfirmasi Otomatis & Pengiriman Kode Akses 5 Huruf
Begitu pembayaran diterima oleh Midtrans, sistem secara otomatis menjalankan langkah berikut tanpa perlu konfirmasi manual dari admin:
1. **Validasi Keamanan**: Memastikan laporan pembayaran benar-benar berasal dari Midtrans dan nominalnya sesuai.
2. **Pembaruan Data Transaksi & Peserta**: Status transaksi diperbarui menjadi **Lunas**, mencatat metode pembayaran serta waktu pembayaran, dan status peserta diubah menjadi **Sudah Bayar**.
3. **Pembuatan Kode Akses Unik**: Sistem membuatkan **kode acak sepanjang 5 huruf kapital** (contoh: `KDFWX`) yang terhubung khusus dengan data peserta tersebut.
4. **Kirim Kode ke WhatsApp Peserta**: Sistem langsung mengirim pesan WhatsApp berisi ucapan terima kasih beserta **Kode Akses 5 huruf** tersebut untuk digunakan sebagai verifikasi peserta.
5. **Pengiriman Ulang Otomatis Jika WhatsApp Sempat Terputus**: Jika saat pembayaran masuk kebetulan layanan WhatsApp sedang gangguan, sistem akan meminta Midtrans mengirim ulang notifikasi beberapa saat kemudian sampai kode akses benar-benar berhasil terkirim ke WhatsApp peserta (dan kode 5 hurufnya tetap sama, tidak berubah).

### 7. Penanganan Jika Terjadi Refund / Kedaluwarsa
- Jika terjadi pembatalan/kedaluwarsa pada tagihan, sistem mencatat statusnya secara otomatis sehingga tidak tertukar dengan tagihan yang lunas.
- Jika suatu saat terjadi *refund* (pengembalian dana), status transaksi dan status peserta otomatis diperbarui menjadi **Refund**.
