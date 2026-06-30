<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Generasi Emas Berkarya (GEMAR)',
            'site_tagline' => 'Bergerak Mempersiapkan Generasi Peduli Bonus Demografi',
            'site_logo' => null, // Will use default text/svg if null
            'site_description' => 'Generasi Emas Berkarya (GEMAR) merupakan komunitas anak muda yang didirikan sejak 2021 dengan misi untuk membuat anak muda bisa saling menginspirasi dan memanfaatkan usia produktif dengan sebaik mungkin guna mempersiapkan "Generasi Peduli Bonus Demografi".',
            'email' => 'info@generasiemasberkarya.org',
            'phone' => '+62 821-1234-5678',
            'address' => 'Gedung GEMAR Center, Jl. Pemuda No. 45, Jakarta Timur, DKI Jakarta, 13220',
            'google_maps_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.471691232871!2d106.88364137583642!3d-6.19934279378839!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f0ab0604b323%3A0xc3cfc324fb703e2c!2sRawamangun%2C%20Pulo%20Gadung%2C%20East%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid',
            'whatsapp_number' => '+6282112345678',
            'whatsapp_text_template' => 'Halo GEMAR, saya tertarik dengan produk UMKM "{product_name}" yang dijual seharga {product_price}. Bagaimana cara pemesanannya?',
            'instagram_url' => 'https://www.instagram.com/generasiemasberkaryaindonesia',
            'youtube_url' => 'https://www.youtube.com/@generasiemasberkaryaindonesia',
            'tiktok_url' => 'https://www.tiktok.com/@generasiemasberkarya',
            'bank_name' => 'Bank Mega',
            'bank_account_number' => '01.069.0016.000057',
            'bank_account_name' => 'Generasi Emas Berkarya',
            'qris_image' => null, // QRIS file path
            'history' => 'Didirikan pada tahun 2021 sebagai wadah kolaborasi anak muda Indonesia yang aktif, kreatif, dan memiliki kesadaran sosial tinggi dalam menghadapi fenomena bonus demografi.',
            'legal_name' => 'Yayasan Generasi Emas Berkarya',
            'sk_kemenkumham' => 'AHU-0012345.AH.01.04.Tahun 2021',
            'established_year' => '2021',
            'vision' => 'Mempersiapkan generasi emas berkarya yang peduli bonus demografi.',
            'mission' => "Mendorong anak muda untuk mengembangkan diri dan meraih potensinya secara maksimal.\nMeningkatkan keterampilan kepenulisan dan karya diri pemuda.\nMembangun kesadaran anak muda akan tanggung jawab sosial dan kepedulian lingkungan.\nMelatih dan mendidik anak muda untuk menjadi seorang pemimpin yang bijak dan berintegritas.",
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
