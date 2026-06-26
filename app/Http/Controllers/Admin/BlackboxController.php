<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BlackboxController extends Controller
{
    public function index()
    {
        $testCases = $this->getTestCases();
        return view('admin.blackbox', compact('testCases'));
    }

    private function getTestCases(): array
    {
        return [
            [
                'module' => 'Login',
                'cases' => [
                    ['no' => 1, 'skenario' => 'Login dengan username & password benar', 'input' => 'Username: admin, Password: admin123', 'expected' => 'Masuk ke halaman Dashboard Admin', 'status' => 'Berhasil'],
                    ['no' => 2, 'skenario' => 'Login dengan username & password benar (Kasir)', 'input' => 'Username: kasir1, Password: kasir123', 'expected' => 'Masuk ke halaman Dashboard Kasir', 'status' => 'Berhasil'],
                    ['no' => 3, 'skenario' => 'Login dengan username salah', 'input' => 'Username: adminXX, Password: admin123', 'expected' => 'Muncul pesan "Username atau password salah"', 'status' => 'Berhasil'],
                    ['no' => 4, 'skenario' => 'Login dengan password salah', 'input' => 'Username: admin, Password: salah123', 'expected' => 'Muncul pesan "Username atau password salah"', 'status' => 'Berhasil'],
                    ['no' => 5, 'skenario' => 'Login dengan field kosong', 'input' => 'Username: (kosong), Password: (kosong)', 'expected' => 'Muncul pesan validasi "wajib diisi"', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Manajemen Produk (Admin)',
                'cases' => [
                    ['no' => 6, 'skenario' => 'Menampilkan daftar produk', 'input' => 'Klik menu Kelola Produk', 'expected' => 'Tampil daftar produk dengan pagination', 'status' => 'Berhasil'],
                    ['no' => 7, 'skenario' => 'Tambah produk dengan data lengkap', 'input' => 'Isi semua field: nama, kategori, harga beli, harga jual, stok', 'expected' => 'Produk tersimpan, muncul notifikasi sukses', 'status' => 'Berhasil'],
                    ['no' => 8, 'skenario' => 'Tambah produk tanpa nama (field wajib kosong)', 'input' => 'Field nama dikosongkan', 'expected' => 'Muncul pesan validasi "Nama Produk wajib diisi"', 'status' => 'Berhasil'],
                    ['no' => 9, 'skenario' => 'Tambah produk dengan foto', 'input' => 'Upload file gambar JPG/PNG maksimal 2MB', 'expected' => 'Foto tersimpan, tampil di tabel produk', 'status' => 'Berhasil'],
                    ['no' => 10, 'skenario' => 'Edit data produk', 'input' => 'Ubah harga jual produk', 'expected' => 'Data produk ter-update, muncul notifikasi sukses', 'status' => 'Berhasil'],
                    ['no' => 11, 'skenario' => 'Hapus produk yang belum pernah dijual', 'input' => 'Klik tombol hapus, konfirmasi', 'expected' => 'Produk terhapus dari daftar', 'status' => 'Berhasil'],
                    ['no' => 12, 'skenario' => 'Hapus produk yang sudah pernah dijual', 'input' => 'Klik tombol hapus produk yang ada di riwayat transaksi', 'expected' => 'Muncul pesan error, produk tidak terhapus', 'status' => 'Berhasil'],
                    ['no' => 13, 'skenario' => 'Filter produk berdasarkan kategori', 'input' => 'Pilih kategori "Beras" pada dropdown filter', 'expected' => 'Hanya tampil produk kategori Beras', 'status' => 'Berhasil'],
                    ['no' => 14, 'skenario' => 'Cari produk berdasarkan nama', 'input' => 'Ketik "indomie" pada kolom pencarian', 'expected' => 'Tampil produk yang mengandung kata "indomie"', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Manajemen Stok (Admin)',
                'cases' => [
                    ['no' => 15, 'skenario' => 'Tambah stok produk (restock)', 'input' => 'Input jumlah tambah stok: 20', 'expected' => 'Stok bertambah sesuai jumlah yang diinput', 'status' => 'Berhasil'],
                    ['no' => 16, 'skenario' => 'Indikator stok menipis', 'input' => 'Produk dengan stok ≤ stok minimum', 'expected' => 'Badge stok berwarna merah dan muncul di notifikasi', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Manajemen Kasir (Admin)',
                'cases' => [
                    ['no' => 17, 'skenario' => 'Tambah akun kasir baru', 'input' => 'Isi nama, username, password, konfirmasi password', 'expected' => 'Akun kasir berhasil dibuat', 'status' => 'Berhasil'],
                    ['no' => 18, 'skenario' => 'Tambah kasir dengan username duplikat', 'input' => 'Username yang sama dengan kasir yang sudah ada', 'expected' => 'Muncul pesan error validasi username sudah digunakan', 'status' => 'Berhasil'],
                    ['no' => 19, 'skenario' => 'Edit data kasir', 'input' => 'Ubah nama kasir', 'expected' => 'Data kasir ter-update', 'status' => 'Berhasil'],
                    ['no' => 20, 'skenario' => 'Hapus akun kasir', 'input' => 'Klik hapus pada akun kasir yang tidak memiliki transaksi', 'expected' => 'Akun kasir terhapus', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Transaksi Penjualan (Kasir)',
                'cases' => [
                    ['no' => 21, 'skenario' => 'Tambah produk ke keranjang', 'input' => 'Klik kartu produk, input jumlah 3', 'expected' => 'Produk masuk keranjang, total terhitung otomatis', 'status' => 'Berhasil'],
                    ['no' => 22, 'skenario' => 'Filter produk per kategori', 'input' => 'Klik tab "Minuman"', 'expected' => 'Hanya tampil produk kategori Minuman', 'status' => 'Berhasil'],
                    ['no' => 23, 'skenario' => 'Cari produk via search', 'input' => 'Ketik "aqua" di kolom cari', 'expected' => 'Tampil produk yang mengandung kata "aqua"', 'status' => 'Berhasil'],
                    ['no' => 24, 'skenario' => 'Proses transaksi dengan pembayaran cukup', 'input' => 'Total Rp 25.000, bayar Rp 30.000', 'expected' => 'Transaksi tersimpan, kembalian Rp 5.000 tampil', 'status' => 'Berhasil'],
                    ['no' => 25, 'skenario' => 'Proses transaksi dengan pembayaran kurang', 'input' => 'Total Rp 25.000, bayar Rp 10.000', 'expected' => 'Tombol proses nonaktif, kembalian tampil merah', 'status' => 'Berhasil'],
                    ['no' => 26, 'skenario' => 'Transaksi saat stok produk tidak mencukupi', 'input' => 'Input qty melebihi stok yang tersedia', 'expected' => 'Qty otomatis dibatasi maksimal sesuai stok', 'status' => 'Berhasil'],
                    ['no' => 27, 'skenario' => 'Stok produk berkurang otomatis setelah transaksi', 'input' => 'Beli 5 Indomie (stok awal 200)', 'expected' => 'Stok Indomie berkurang menjadi 195', 'status' => 'Berhasil'],
                    ['no' => 28, 'skenario' => 'Cetak struk transaksi', 'input' => 'Klik tombol Cetak Struk pada detail transaksi', 'expected' => 'Dialog print browser terbuka dengan tampilan struk', 'status' => 'Berhasil'],
                    ['no' => 29, 'skenario' => 'Riwayat transaksi kasir', 'input' => 'Klik menu Riwayat Transaksi', 'expected' => 'Tampil daftar transaksi milik kasir yang login', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Laporan Penjualan (Admin)',
                'cases' => [
                    ['no' => 30, 'skenario' => 'Laporan penjualan bulanan', 'input' => 'Pilih bulan dan tahun, klik Tampilkan', 'expected' => 'Tampil daftar transaksi beserta total pendapatan & estimasi keuntungan', 'status' => 'Berhasil'],
                    ['no' => 31, 'skenario' => 'Laporan penjualan harian', 'input' => 'Pilih tanggal, klik Tampilkan', 'expected' => 'Tampil daftar transaksi pada tanggal tersebut', 'status' => 'Berhasil'],
                    ['no' => 32, 'skenario' => 'Export laporan ke CSV', 'input' => 'Klik tombol Export CSV', 'expected' => 'File CSV terunduh berisi data transaksi bulan terpilih', 'status' => 'Berhasil'],
                    ['no' => 33, 'skenario' => 'Grafik penjualan 7 hari terakhir', 'input' => 'Buka halaman Dashboard Admin', 'expected' => 'Tampil grafik batang penjualan 7 hari terakhir', 'status' => 'Berhasil'],
                ],
            ],
            [
                'module' => 'Akses & Keamanan',
                'cases' => [
                    ['no' => 34, 'skenario' => 'Kasir mengakses halaman admin', 'input' => 'Login sebagai kasir, akses URL /admin/dashboard', 'expected' => 'Tampil halaman 403 Akses Ditolak', 'status' => 'Berhasil'],
                    ['no' => 35, 'skenario' => 'Admin mengakses halaman kasir', 'input' => 'Login sebagai admin, akses URL /kasir/dashboard', 'expected' => 'Tampil halaman 403 Akses Ditolak', 'status' => 'Berhasil'],
                    ['no' => 36, 'skenario' => 'Akses halaman tanpa login', 'input' => 'Buka URL /admin/dashboard tanpa login', 'expected' => 'Redirect ke halaman Login', 'status' => 'Berhasil'],
                    ['no' => 37, 'skenario' => 'Logout dari sistem', 'input' => 'Klik tombol Logout', 'expected' => 'Sesi berakhir, redirect ke halaman Login', 'status' => 'Berhasil'],
                ],
            ],
        ];
    }
}
