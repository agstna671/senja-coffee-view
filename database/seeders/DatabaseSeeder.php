<?php

namespace Database\Seeders;

use App\Models\CafeProfile;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin default
        User::firstOrCreate(
            ['email' => 'admin@senjacoffee.com'],
            [
                'name' => 'Admin Senja',
                'password' => Hash::make('password123'),
            ]
        );

        // Profil kafe default
        CafeProfile::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Senja Coffee View',
                'tagline' => 'Ngopi santai sambil menikmati city light dari lereng Muria',
                'story' => 'Terletak di kawasan sejuk Desa Colo, Senja Coffee View menghadirkan ruang singgah terbuka dengan pemandangan alam pegunungan dan panorama gemerlap lampu kota saat senja hingga malam hari.',
                'address' => 'Desa Colo, Kecamatan Dawe, Kabupaten Kudus',
                'open_time' => '14:00',
                'close_time' => '23:00',
            ]
        );

        // Kategori menu (disertai slug)
        $kopi    = Category::firstOrCreate(['slug' => Str::slug('Kopi')], ['name' => 'Kopi']);
        $nonKopi = Category::firstOrCreate(['slug' => Str::slug('Non Kopi')], ['name' => 'Non Kopi']);
        $sachet  = Category::firstOrCreate(['slug' => Str::slug('Minuman Sachet & Susu')], ['name' => 'Minuman Sachet & Susu']);
        $makanan = Category::firstOrCreate(['slug' => Str::slug('Makanan')], ['name' => 'Makanan']);
        $camilan = Category::firstOrCreate(['slug' => Str::slug('Camilan')], ['name' => 'Camilan']);

        $menus = [
            // 1. KOPI
            ['category_id' => $kopi->id, 'name' => 'Kopi Muria', 'price' => 5000, 'description' => 'Seduhan kopi khas lereng Gunung Muria dengan aroma autentik.', 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Kopi Klotok Ori', 'price' => 6000, 'description' => 'Kopi tradisional yang direbus langsung untuk cita rasa pekat.', 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Kopi Klotok Coklat', 'price' => 8000, 'description' => 'Perpaduan kopi klotok pekat dengan manis lembut coklat.', 'is_featured' => false],
            ['category_id' => $kopi->id, 'name' => 'Kopi Klotok Vanila', 'price' => 8000, 'description' => 'Kopi klotok dengan sentuhan aroma vanila hangat.', 'is_featured' => false],

            // 2. NON KOPI
            ['category_id' => $nonKopi->id, 'name' => 'Wedang Rempah Senja', 'price' => 8000, 'description' => 'Minuman rempah tradisional penghangat tubuh khas Senja Coffee.', 'is_featured' => true],
            ['category_id' => $nonKopi->id, 'name' => 'Wedang Jahe', 'price' => 5000, 'description' => 'Seduhan jahe hangat cocok untuk udara sejuk pegunungan.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Es Teh', 'price' => 4000, 'description' => 'Teh manis dingin segar.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Es Sirup', 'price' => 5000, 'description' => 'Minuman sirup manis dingin.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Es Jeruk', 'price' => 5000, 'description' => 'Perasan jeruk segar dengan es.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Milk Tea', 'price' => 7000, 'description' => 'Perpaduan teh pilihan dan susu lembut.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Choco Tea', 'price' => 7000, 'description' => 'Kombinasi unik teh dan coklat manis.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Lemon Squash', 'price' => 8000, 'description' => 'Minuman soda segar dengan perasan lemon.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Strawberry Squash', 'price' => 8000, 'description' => 'Soda segar rasa stroberi.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Jeruk Squash', 'price' => 8000, 'description' => 'Soda segar dengan rasa jeruk.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Melon Squash', 'price' => 8000, 'description' => 'Soda manis menyegarkan rasa melon.', 'is_featured' => false],
            ['category_id' => $nonKopi->id, 'name' => 'Leci Squash', 'price' => 8000, 'description' => 'Minuman soda segar dengan aroma leci.', 'is_featured' => false],

            // 3. MINUMAN SACHET & SUSU
            ['category_id' => $sachet->id, 'name' => 'Aneka Kopi Sachet', 'price' => 5000, 'description' => 'Berbagai varian kopi instan sachet disajikan hangat maupun dingin.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Aneka Nutrisari', 'price' => 5000, 'description' => 'Minuman rasa buah dingin menyegarkan.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Susu Putih', 'price' => 5000, 'description' => 'Susu putih hangat atau dingin.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Susu Coklat', 'price' => 5000, 'description' => 'Susu coklat nikmat disajikan hangat maupun es.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Dencow', 'price' => 8000, 'description' => 'Susu Dancow creamy hangat atau dingin.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Milo', 'price' => 5000, 'description' => 'Minuman coklat malt Milo hangat atau es.', 'is_featured' => false],
            ['category_id' => $sachet->id, 'name' => 'Zee', 'price' => 8000, 'description' => 'Minuman susu Zee nikmat disajikan hangat atau dingin.', 'is_featured' => false],

            // 4. MAKANAN
            ['category_id' => $makanan->id, 'name' => 'Mie Rebus + Telur', 'price' => 10000, 'description' => 'Mie kuah hangat lengkap dengan telur dan sayuran.', 'is_featured' => false],
            ['category_id' => $makanan->id, 'name' => 'Mie Goreng + Telur', 'price' => 10000, 'description' => 'Mie goreng gurih disajikan dengan telur.', 'is_featured' => false],
            ['category_id' => $makanan->id, 'name' => 'Pop Mie', 'price' => 10000, 'description' => 'Mie instan cup praktis disajikan hangat.', 'is_featured' => false],
            ['category_id' => $makanan->id, 'name' => 'Nasi Pecel Pakis', 'price' => 12000, 'description' => 'Nasi pecel khas Colo Muria dengan sayur pakis segar dan bumbu kacang.', 'is_featured' => true],
            ['category_id' => $makanan->id, 'name' => 'Ayam Goreng Senja', 'price' => 25000, 'description' => 'Paket ayam goreng bumbu khas lengkap dengan nasi, sambal, dan lalapan.', 'is_featured' => true],
            ['category_id' => $makanan->id, 'name' => 'Nila Goreng + Nasi', 'price' => 20000, 'description' => 'Ikan nila goreng renyah disajikan dengan nasi hangat dan sambal.', 'is_featured' => false],
            ['category_id' => $makanan->id, 'name' => 'Lele Goreng + Nasi', 'price' => 17000, 'description' => 'Pecel lele goreng gurih lengkap dengan nasi dan sambal.', 'is_featured' => false],

            // 5. CAMILAN
            ['category_id' => $camilan->id, 'name' => 'Tahu Walik Mercon', 'price' => 10000, 'description' => 'Tahu walik renyah dengan isian pedas mercon.', 'is_featured' => true],
            ['category_id' => $camilan->id, 'name' => 'Tahu Walik Original', 'price' => 10000, 'description' => 'Tahu walik gurih renyah disajikan hangat.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Tahu Bakso', 'price' => 10000, 'description' => 'Tahu isi adonan bakso gurih.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Bakwan Sayur', 'price' => 10000, 'description' => 'Gorengan bakwan sayur renyah pendamping kopi.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Mendoan', 'price' => 10000, 'description' => 'Tempe mendoan hangat dengan sambal kecap.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Sempolan', 'price' => 10000, 'description' => 'Camilan sempol ayam goreng gurih.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Pangsit', 'price' => 10000, 'description' => 'Pangsit goreng renyah.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Pisang Goreng', 'price' => 10000, 'description' => 'Pisang goreng manis hangat cocok untuk teman ngopi.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Getuk', 'price' => 10000, 'description' => 'Getuk goreng manis khas tradisional.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Cireng', 'price' => 10000, 'description' => 'Cireng crispy disajikan dengan bumbu rujak/sambal.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Kentang Goreng', 'price' => 10000, 'description' => 'French fries gurih disajikan hangat.', 'is_featured' => false],
            ['category_id' => $camilan->id, 'name' => 'Sosis', 'price' => 10000, 'description' => 'Sosis goreng dengan saus pendamping.', 'is_featured' => false],
        ];

        foreach ($menus as $item) {
            Menu::updateOrCreate(
                ['name' => $item['name']],
                array_merge($item, ['is_available' => true])
            );
        }
    }
}