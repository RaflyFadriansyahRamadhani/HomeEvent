<?php

namespace Database\Seeders;

use App\Models\Acara;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\TentangKami;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@homeevent.test'],
            ['name' => 'Kazutora18', 'password' => Hash::make('password'), 'role' => 'admin', 'email_verified_at' => now()]
        );

        User::updateOrCreate(
            ['email' => 'tamu@homeevent.test'],
            ['name' => 'Tamu', 'password' => Hash::make('password'), 'role' => 'tamu', 'email_verified_at' => now()]
        );

        $kategori = [
            ['nama' => 'J-Pop', 'gambar' => 'img/kategori/jpop.jpg'],
            ['nama' => 'K-Pop', 'gambar' => 'img/kategori/kpop.jpg'],
            ['nama' => 'Pop', 'gambar' => 'img/kategori/pop.jpg'],
            ['nama' => 'Cosplay', 'gambar' => 'img/kategori/cosplay.jpg'],
            ['nama' => 'Koplo', 'gambar' => 'img/kategori/koplo.jpg'],
            ['nama' => 'Rock', 'gambar' => 'img/kategori/rock.jpg'],
        ];

        foreach ($kategori as $item) {
            Kategori::updateOrCreate(['nama' => $item['nama']], $item);
        }

        $acara = [
            ['nama' => 'J-Pop Aky We', 'genre' => 'J-Pop', 'tanggal' => 'Jakarta, 20 Agustus 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/jpop.jpg', 'status' => 'published'],
            ['nama' => 'Koplo Night', 'genre' => 'Koplo', 'tanggal' => 'Jakarta, 09 Agustus 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/koplo.jpg', 'status' => 'published'],
            ['nama' => 'Jpop', 'genre' => 'J-Pop', 'tanggal' => 'Jakarta, 15 Agustus 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/jpop.jpg', 'status' => 'published'],
            ['nama' => 'Kpop', 'genre' => 'K-Pop', 'tanggal' => 'Jakarta, 08 Agustus 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/kpop.jpg', 'status' => 'published'],
            ['nama' => 'Cosplay Fest', 'genre' => 'Cosplay', 'tanggal' => 'Jakarta, 02 Agustus 2024', 'tempat' => 'Balai Kartini, Jakarta', 'gambar' => 'img/kategori/cosplay.jpg', 'status' => 'published'],
            ['nama' => 'Pop Party', 'genre' => 'Pop', 'tanggal' => 'Jakarta, 27 Juli 2024', 'tempat' => 'Senayan Park, Jakarta', 'gambar' => 'img/kategori/pop.jpg', 'status' => 'published'],
            ['nama' => 'Rock in Jakarta', 'genre' => 'Rock', 'tanggal' => 'Jakarta, 20 Juli 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/rock.jpg', 'status' => 'published'],
            ['nama' => 'Koplo Akustik', 'genre' => 'Koplo', 'tanggal' => 'Jakarta, 30 Agustus 2024', 'tempat' => 'Talidari Cafe, Bekasi', 'gambar' => 'img/kategori/koplo.jpg', 'status' => 'pending'],
        ];

        foreach ($acara as $item) {
            Acara::updateOrCreate(['nama' => $item['nama']], $item + [
                'link' => 'https://www.ticket.com/homeevent',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            ]);
        }

        $rock = Kategori::where('nama', 'Rock')->first();
        $jpop = Kategori::where('nama', 'J-Pop')->first();

        Artikel::updateOrCreate(['judul' => '5 Videoklip Rock terbaru yang sangat digemari'], [
            'kategori_id' => $rock->id,
            'gambar' => 'img/kategori/rock.jpg',
            'tanggal' => 'Jakarta 20 Agustus 2024',
            'penulis' => 'Rafly Maguaire',
            'konten' => "Lorem ipsum odor amet, consectetuer adipiscing elit. Purus mollis consequat eget a turpis tincidunt magnis. Malesuada penatibus facilisi integer aliquet ex. Etiam maecenas tempus iaculis mi mi fringilla morbi. Fringilla ut ligula molestie eu sociosqu et. Vestibulum aliquet vel habitasse nunc gravida eget.\n\nAliquam luctus duis est pulvinar ad morbi. Neque amet rutrum habitant id vitae hac fringilla ultricies. Eget ultricies nunc ridiculus molestie suspendisse mollis ridiculus suscipit. Ridiculus quisque ante volutpat est vehicula eu non. Nulla dis nibh lectus libero elementum tellus quis? Consequat augue lobortis in quam efficitur lectus eleifend, primis nec.\n\nPharetra tempor eget lorem nullam tempus. Condimentum gravida erat integer; nisl auctor ornare justo velit? Molestie volutpat sapien tristique sodales porttitor nostra pellentesque aenean.",
        ]);

        Artikel::updateOrCreate(['judul' => 'Kenalan sama scene J-Pop Jakarta'], [
            'kategori_id' => $jpop->id,
            'gambar' => 'img/kategori/jpop.jpg',
            'tanggal' => 'Jakarta 18 Agustus 2024',
            'penulis' => 'Rafly Maguaire',
            'konten' => "Scene J-Pop di Jakarta makin ramai tiap tahun. Komunitasnya kecil tapi rapat, dan hampir tiap bulan ada acara kecil di kafe atau aula komunitas.\n\nYang bikin menarik: penontonnya ikut nyanyi, ikut koreografi, dan sering bawa lightstick sendiri. Suasananya lebih kayak pertemuan komunitas daripada konser besar.",
        ]);

        TentangKami::updateOrCreate(['id' => 1], [
            'logo' => 'img/logo.png',
            'deskripsi' => 'Home Event adalah platform yang mengumpulkan acara, artikel, dan berita singkat dalam satu tempat. Dari konser kecil di kafe sampai festival komunitas, semuanya bisa ditemukan di sini.',
        ]);
    }
}
