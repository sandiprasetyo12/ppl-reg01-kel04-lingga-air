# Kontribusi Anggota PPL - Lingga Air

- **Nama:** Kamila Nadia Hapsari
- **NIM:** 102092400018
- **Username GitHub:** KamilaNH
- **Fitur Sprint 1:** F-04 (Verifikasi Pengajuan)
- **Aktor:** BPBD Kabupaten Purbalingga (Operator Bidang Kedaruratan & Logistik)
- **Daftar PBI Sprint 1:** PBI-010, PBI-011, PBI-012

---

### Status Integrasi & Arsitektur F-04 (Verifikasi Pengajuan)
- **Integrasi Penuh Hulu-Hilir**: Menerima tiket permohonan dari F-03 (Pengajuan Desa) dan memvalidasi silang data terhadap F-01 (Data Master Desa) dan F-02 (Cek Kelayakan AHP-SAW).
- **Pengurutan Prioritas Berbasis Algoritma**: Antrean tiket secara otomatis terurut secara *descending* berdasarkan `skor_ahp_saw` (rentang 0-100). Tiket berkategori Aman (< 40.00) tidak dimunculkan karena dicegat di F-02.
- **Audit Trail Log Permanen**: Seluruh penetapan keputusan (Disetujui, Ditolak, Revisi) tersimpan secara atomik dengan `DB::transaction` ke tabel `keputusan_permohonans` beserta verifikator BPBD, tanggal-jam, volume air yang disetujui, dan catatan alasan wajib.
- **Standarisasi UI/UX Desain**: Menggunakan INA Digital Design System (IDDS) tokens, Google Fonts Poppins, palet warna resmi Lingga Air (Primary `#00629B`), dan harmonisasi sidebar terpadu.

---

### Checklist PBI & Technical Tasks (Semua Terpenuhi 100%)

#### PBI-010 | Antrean pengajuan terurut skor AHP-SAW dan detail permohonan
- **Aktor**: BPBD Purbalingga
- **User Story**: Sebagai BPBD Purbalingga, saya ingin melihat antrean pengajuan terurut skor prioritas AHP-SAW beserta detail data permohonan, agar dapat menelaah desa yang paling darurat secara cepat dan objektif.
- **Acceptance Criteria**:
  - [x] Antrean tiket permohonan otomatis terurut dari skor prioritas tertinggi ke terendah berdasarkan pembobotan AHP-SAW.
  - [x] Mengklik tiket membuka detail lengkap: data kondisi kekeringan desa, kalkulasi skor kriteria, surat permohonan Kepala Desa, dan foto kondisi lapangan.
- **Technical Tasks**:
  - [x] Membuat migration dan model `Permohonan` dengan kolom `skor_ahp_saw` dan snapshot JSON `rincian_kriteria`.
  - [x] Membuat query antrean pengajuan terurut descending (`orderBy('skor_ahp_saw', 'desc')`) di `VerifikasiController@index`.
  - [x] Membuat kartu ringkasan metrik statistik verifikasi (Total Pengajuan, Menunggu Verifikasi, Disetujui, Perlu Tindak Lanjut).
  - [x] Membuat halaman antrean verifikasi interaktif dengan filter status dan pencarian desa (`verifikasi.index`).
  - [x] Membuat halaman detail lengkap permohonan (`verifikasi.show`) yang memuat data demografi, kalkulasi 4 kriteria AHP-SAW, modal preview Surat Kades, dan foto lapangan.
  - [x] Menghubungkan relasi Eloquent `Permohonan` ke `Desa` dan `KeputusanPermohonan`.
  - [x] Memeriksa hasil terhadap Acceptance Criteria.

#### PBI-011 | Penetapan keputusan Disetujui atau Ditolak disertai alasan tertulis
- **Aktor**: BPBD Purbalingga
- **User Story**: Sebagai BPBD Purbalingga, saya ingin menetapkan keputusan Disetujui atau Ditolak disertai alasan tertulis, agar penetapan bantuan transparan dan dapat dipertanggungjawabkan.
- **Acceptance Criteria**:
  - [x] Admin BPBD dapat menetapkan keputusan Disetujui atau Ditolak langsung pada antarmuka verifikasi.
  - [x] Penolakan wajib disertai alasan tertulis yang jelas, dan seluruh riwayat keputusan (verifikator, stempel waktu, dan catatan) tersimpan pada log sistem.
- **Technical Tasks**:
  - [x] Membuat migration dan model `KeputusanPermohonan` sebagai audit trail log.
  - [x] Membuat modal interaktif Disetujui dengan input alokasi volume air tangki (otomatis formula `tangki * 5.000 liter`).
  - [x] Membuat modal interaktif Ditolak dengan input catatan alasan wajib.
  - [x] Menerapkan validasi backend `'catatan_alasan' => 'required_if:status_keputusan,Ditolak,Revisi|min:5'`.
  - [x] Menerapkan transaksi database (`DB::transaction`) untuk menjaga konsistensi antara status permohonan dan pencatatan audit log.
  - [x] Menampilkan riwayat kronologis audit log pada halaman detail permohonan.
  - [x] Memeriksa hasil terhadap Acceptance Criteria.

#### PBI-012 | Permintaan perbaikan data (Revisi) pada permohonan
- **Aktor**: BPBD Purbalingga
- **User Story**: Sebagai BPBD Purbalingga, saya ingin meminta perbaikan data (revisi) pada permohonan yang berkasnya belum lengkap, agar desa yang masih membutuhkan tidak langsung digugurkan.
- **Acceptance Criteria**:
  - [x] Admin BPBD dapat mengubah status tiket menjadi Revisi dengan mencantumkan catatan spesifik dokumen yang perlu diperbaiki.
  - [x] Perwakilan desa menerima pemberitahuan revisi, dan pengajuan dapat diarsipkan jika tidak diperbaiki hingga batas waktu yang ditentukan.
- **Technical Tasks**:
  - [x] Membuat tombol aksi dan modal interaktif Minta Revisi Berkas pada antarmuka verifikasi.
  - [x] Memvalidasi input catatan perbaikan dokumen yang wajib diisi (minimal 5 karakter).
  - [x] Menyinkronkan perubahan status menjadi `Revisi` ke tabel permohonan dan tabel pengajuan desa secara dua arah.
  - [x] Memastikan catatan revisi tercatat di audit trail dan terbaca oleh perwakilan desa.
  - [x] Memeriksa hasil terhadap Acceptance Criteria.
