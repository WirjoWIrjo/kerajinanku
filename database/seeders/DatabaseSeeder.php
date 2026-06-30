<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $produks = [
            [
                'gambar'      => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=600&h=400&fit=crop',
                'nama_produk' => 'Vas Bunga Rotan Alam',
                'bahan'       => 'Rotan',
                'harga'       => 285000,
                'pengrajin'   => 'Pak Sukirman',
                'stok'        => 15,
            ],
            [
                'gambar'      => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&h=400&fit=crop',
                'nama_produk' => 'Topi Pantai Anyaman Bali',
                'bahan'       => 'Pandan',
                'harga'       => 75000,
                'pengrajin'   => 'Ibu Made Lestari',
                'stok'        => 25,
            ],
            [
                'gambar'      => 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=600&h=400&fit=crop',
                'nama_produk' => 'Tas Tangan Batik Tulis',
                'bahan'       => 'Kain Katun',
                'harga'       => 195000,
                'pengrajin'   => 'Ibu Siti Nurhaliza',
                'stok'        => 10,
            ],
            [
                'gambar'      => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&h=400&fit=crop',
                'nama_produk' => 'Lukisan Kanvas Abstrak',
                'bahan'       => 'Kanvas & Cat Air',
                'harga'       => 450000,
                'pengrajin'   => 'Budi Santoso',
                'stok'        => 5,
            ],
            [
                'gambar'      => 'https://images.unsplash.com/photo-1560421683-6856ea585c78?w=600&h=400&fit=crop',
                'nama_produk' => 'Gelang Manik Khas Dayak',
                'bahan'       => 'Manik Kaca',
                'harga'       => 45000,
                'pengrajin'   => 'Pak Adi Dayak',
                'stok'        => 50,
            ],
            [
                'gambar'      => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=600&h=400&fit=crop',
                'nama_produk' => 'Kerajinan Ukiran Kayu Jati',
                'bahan'       => 'Kayu Jati',
                'harga'       => 375000,
                'pengrajin'   => 'Pak Tri Hartono',
                'stok'        => 0,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }

        // Seed Pesanan
        $pesanans = [
            ['nama_pelanggan' => 'Andi Wijaya', 'produk_id' => 1, 'jumlah' => 2, 'tanggal_pesanan' => '2026-06-15'],
            ['nama_pelanggan' => 'Rina Susanti', 'produk_id' => 3, 'jumlah' => 1, 'tanggal_pesanan' => '2026-06-20'],
            ['nama_pelanggan' => 'Budi Hartono', 'produk_id' => 5, 'jumlah' => 5, 'tanggal_pesanan' => '2026-06-22'],
            ['nama_pelanggan' => 'Dewi Lestari', 'produk_id' => 2, 'jumlah' => 3, 'tanggal_pesanan' => '2026-06-25'],
            ['nama_pelanggan' => 'Eka Putri', 'produk_id' => 4, 'jumlah' => 1, 'tanggal_pesanan' => '2026-06-28'],
        ];

        foreach ($pesanans as $pesanan) {
            Pesanan::create($pesanan);
        }
    }
}
