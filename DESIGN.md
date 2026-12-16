# DESIGN.md — SIKA PTQ Amsa001

Arah visual yang sudah dipakai aplikasi keuangan pesantren ini. Dokumen ini
mencatat identitas yang ada, bukan menambah gaya baru.

## Identitas

- Produk: SIKA PTQ Amsa001, sistem informasi keuangan dan tagihan santri.
- Pengguna: bendahara, administrator, pengasuh (lihat saja), dan wali santri di portal.
- Konteks pemakaian: pekerjaan administratif harian, sering diulang, sering
  dibuka di ponsel saat menerima pembayaran.
- Kesan yang dijaga: amanah, tenang, rapi, dan mudah dipindai. Bukan promosi,
  bukan dashboard startup, bukan halaman kampanye.

## Kepribadian

- Formal tetapi tidak kaku.
- Padat informasi, tetapi tidak sesak.
- Islami melalui nama, logo, dan isi, bukan melalui ornamen dekoratif.
- Angka dan status harus lebih menonjol daripada hiasan.

## Palet

Warna inti diambil dari konfigurasi Tailwind di `resources/views/layouts/app.blade.php`.

| Peran | Warna |
|---|---|
| Merek utama | `brand-800 #1e40af`, `brand-700 #1d4ed8`, `brand-600 #2563eb` |
| Latar merek muda | `brand-50 #eff6ff`, `brand-100 #dbeafe` |
| Aksen emas (logo dan penanda kecil) | `gold-400 #facc15`, `gold-500 #eab308`, `gold-600 #ca8a04` |
| Latar aplikasi | `bg-slate-100` (admin), `bg-slate-50` (publik/portal) |
| Permukaan | `bg-white`, border `gray-100` / `gray-200` |
| Teks utama | `slate-800`, `gray-900` |
| Teks sekunder | `gray-500`, `gray-400` |
| Pemasukan | `emerald-600` / `emerald-50` |
| Pengeluaran dan pembatalan | `rose-600` / `rose-50` |
| Informasi dan foto bukti | `sky-600` / `sky-50` |
| Bisyarah | `violet-600` / `violet-50` |
| Santri putra | `blue-700` / `blue-50` |
| Santri putri | `fuchsia-700` / `fuchsia-50` |

Aturan pemakaian: warna semantik di atas dipakai untuk status dan kategori,
bukan untuk memperindah halaman. Jangan menambah palet baru tanpa alasan nyata.

## Tipografi

- Keluarga: `font-sans` (tumpukan system UI Tailwind). `Instrument Sans`
  didefinisikan di `resources/css/app.css`, tetapi layout saat ini memakai
  Tailwind lokal sehingga yang tampil adalah tumpukan system UI.
- Judul halaman: `text-2xl font-bold`, satu per halaman.
- Judul kartu dan angka utama: `font-extrabold`.
- Label kecil: `text-[10px]` sampai `text-xs`, `font-semibold` atau `font-bold`,
  sering `uppercase tracking-wider`.
- Isi: `text-sm`; keterangan: `text-xs` atau `text-[11px]`.
- Angka uang selalu format Indonesia: `Rp 1.250.000`, bukan `IDR 1,250,000`.

## Bentuk dan Permukaan

- Kartu: `rounded-2xl`, `bg-white`, `border border-gray-100`, `shadow-sm`.
- Kontrol dan tombol: `rounded-xl`.
- Badge dan tombol kecil: `rounded-lg`.
- Pemisah: garis tipis `border-gray-100` atau `border-gray-200`, bukan bayangan tebal.
- Latar berwarna muda hanya untuk membedakan kelompok informasi, bukan lapisan dekoratif.

## Susunan Halaman

- Panel pengurus memakai sidebar kiri `lg:pl-64` yang bisa diringkas menjadi
  `5rem`, header atas, konten `max-w-7xl`, lalu footer alamat dan kontak bendahara.
- Halaman publik, login, dan portal wali memakai navbar atas tanpa sidebar.
- Di ponsel: navigasi bawah, tombol kembali ke atas, dan tabel yang bisa digeser
  mendatar. Form menjadi satu kolom.
- Setiap halaman admin dimulai dengan judul dan satu baris keterangan, lalu
  konten. Tidak ada hero, ilustrasi besar, atau kartu sambutan.
- Grid kartu statistik dipakai di dashboard; halaman daftar memakai tabel.

## Komponen

- Tombol aksi utama memakai warna konteks: `brand` untuk navigasi dan aksi umum,
  `emerald` untuk menyimpan pemasukan, `rose` untuk pengeluaran, `sky` untuk
  melihat foto, `violet` untuk Bisyarah.
- Ikon memakai Font Awesome yang sudah di-host lokal, bukan emoji.
- Status memakai teks yang jelas, misalnya `Lunas`, `Sebagian`, `Belum Bayar`,
  `Dibatalkan`; warna badge hanya penguat.
- Aksi yang mengubah data tidak ditampilkan kepada pengguna mode lihat-saja.
- Tautan PDF dan foto bukti membuka tab baru.

## Bahasa

- Bahasa Indonesia, kalimat pendek, istilah yang dipakai pesantren.
- "Marhalah" di antarmuka; `santri_group` hanya nama internal.
- Sebut nominal, tanggal, dan nama dengan apa adanya. Tidak ada angka contoh,
  klaim, atau pujian yang tidak berasal dari data.
- Kata kerja tombol menjelaskan hasil: "Simpan Pemasukan", "Batalkan",
  "Unduh Kuitansi", "Lihat Foto".

## Gerak

- Transisi hanya untuk perubahan keadaan: sidebar, hover, buka-tutup menu.
- Tidak ada animasi masuk, parallax, atau gerak dekoratif di panel admin.
- `MOTION 1`.

## Dials

`Dial: ENERGY 1 / RHYTHM 2 / MOTION 1`

- ENERGY 1: tenang, tanpa elemen yang berteriak.
- RHYTHM 2: pola konsisten untuk tabel dan form, variasi secukupnya di dashboard.
- MOTION 1: hampir tanpa gerak.

## Batas

- Jangan mengubah warna merek, logo, atau tata letak shell tanpa permintaan.
- Jangan menambahkan dark mode, ilustrasi, atau komponen dekoratif baru sebagai
  bagian dari tugas yang tidak memintanya.
- Perubahan UI harus tetap mempertahankan fitur yang sudah disetujui dan
  menghapus fitur yang sudah diputuskan untuk dihapus.
