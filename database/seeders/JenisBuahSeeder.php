<?php

namespace Database\Seeders;

use App\Models\JenisBuah;
use Illuminate\Database\Seeder;

class JenisBuahSeeder extends Seeder
{
    public function run(): void
    {
        $buahs = [
            ['nama' => 'Apel', 'deskripsi' => 'Buah apel segar dengan berbagai varietas seperti Fuji, Granny Smith, dan Red Delicious.'],
            ['nama' => 'Mangga', 'deskripsi' => 'Buah mangga tropis yang manis, varietas populer termasuk Harum Manis dan Gedong Gincu.'],
            ['nama' => 'Jeruk', 'deskripsi' => 'Buah jeruk kaya vitamin C, termasuk jeruk mandarin, navel, dan sunkist.'],
            ['nama' => 'Pisang', 'deskripsi' => 'Buah pisang yang kaya kalium, varietas seperti Cavendish, Raja, dan Ambon.'],
            ['nama' => 'Anggur', 'deskripsi' => 'Buah anggur yang tumbuh dalam tandan, tersedia dalam varietas hijau, merah, dan hitam.'],
            ['nama' => 'Semangka', 'deskripsi' => 'Buah semangka besar dengan daging buah merah yang menyegarkan dan kaya air.'],
            ['nama' => 'Strawberry', 'deskripsi' => 'Buah strawberry merah dengan rasa manis asam, kaya antioksidan.'],
            ['nama' => 'Pepaya', 'deskripsi' => 'Buah pepaya tropis dengan daging buah oranye, kaya enzim papain.'],
            ['nama' => 'Nanas', 'deskripsi' => 'Buah nanas tropis dengan rasa manis asam yang khas dan kaya vitamin C.'],
            ['nama' => 'Durian', 'deskripsi' => 'Raja buah dengan aroma kuat dan daging buah yang creamy, varietas Musang King dan Montong.'],
        ];

        foreach ($buahs as $buah) {
            JenisBuah::create($buah);
        }
    }
}
