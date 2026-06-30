<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Volunteer;
use App\Models\DonationCampaign;
use App\Models\Donation;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Models\Banner;
use App\Models\User;
use App\Models\TeamMember;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'superadmin@gemar.org')->first() ?? User::first();
        $authorId = $author ? $author->id : 1;

        // 1. Programs
        $prog1 = Program::create([
            'name' => 'Coaching & Forum Kepemimpinan',
            'slug' => 'coaching-dan-forum-kepemimpinan',
            'description' => 'Program pelatihan intensif kepemimpinan untuk melatih anak muda menjadi seorang pemimpin masa depan yang berempati, bijak membuat keputusan, dan memiliki tanggung jawab sosial.',
            'target' => 500,
            'status' => 'active',
        ]);

        $prog2 = Program::create([
            'name' => 'Kepenulisan Buku Antologi',
            'slug' => 'kepenulisan-buku-antologi',
            'description' => 'Mendorong kreativitas dan karya diri anak muda melalui kepenulisan buku antologi inspiratif, mendokumentasikan pemikiran, opini, serta janji-janji masa depan generasi emas.',
            'target' => 200,
            'status' => 'active',
        ]);

        $prog3 = Program::create([
            'name' => 'Kegiatan Aksi Sosial',
            'slug' => 'kegiatan-aksi-sosial',
            'description' => 'Program pengabdian masyarakat langsung di bidang pendidikan, lingkungan, dan bantuan kemanusiaan untuk melatih empati sosial pemuda terhadap lingkungan sekitar.',
            'target' => 1000,
            'status' => 'active',
        ]);

        // 2. Events
        $event1 = Event::create([
            'program_id' => $prog1->id,
            'name' => 'Forum GEMAR Batch 3 - 2026 x Beyond Success',
            'slug' => 'forum-gemar-batch-3-2026-x-beyond-success',
            'description' => 'Program coaching intensif kepemimpinan kolaborasi dengan Beyond Success dari John C. Maxwell. Pelatihan ini membedah nilai-nilai kepemimpinan berkualitas dunia bagi anak muda.',
            'status' => 'running',
            'start_date' => now()->subDays(2),
            'end_date' => now()->addDays(5),
            'location' => 'GEMAR Hall, Jakarta Timur & Online Zoom',
        ]);

        $event2 = Event::create([
            'program_id' => $prog2->id,
            'name' => 'Launching Buku Antologi Jilid 3 "Ombak Inspirasi"',
            'slug' => 'launching-buku-antologi-jilid-3-ombak-inspirasi',
            'description' => 'Acara peluncuran buku antologi hasil karya para penulis muda GEMAR Batch 3 yang berisi kumpulan narasi inspiratif bertema kepedulian sosial.',
            'status' => 'finished',
            'start_date' => now()->subDays(15),
            'end_date' => now()->subDays(15)->addHours(4),
            'location' => 'Perpustakaan Nasional RI, Jakarta',
        ]);

        $event3 = Event::create([
            'program_id' => $prog3->id,
            'name' => 'Aksi Penanaman Pohon dan Bersih Pantai 2026',
            'slug' => 'aksi-penanaman-pohon-dan-bersih-pantai-2026',
            'description' => 'Aksi nyata pelestarian lingkungan pantai dengan menanam 1.000 bibit mangrove dan membersihkan sampah plastik untuk pemulihan ekosistem.',
            'status' => 'upcoming',
            'start_date' => now()->addDays(20),
            'end_date' => now()->addDays(20)->addHours(6),
            'location' => 'Pantai Marunda, Jakarta Utara',
        ]);

        // 3. Event Registrations (Participants)
        EventRegistration::create([
            'event_id' => $event1->id,
            'name' => 'Rian Hidayat',
            'email' => 'rian@gmail.com',
            'phone' => '081299887766',
            'organization' => 'Universitas Indonesia',
            'status' => 'registered',
        ]);
        EventRegistration::create([
            'event_id' => $event1->id,
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'phone' => '081377889900',
            'organization' => 'BEM UNJ',
            'status' => 'registered',
        ]);
        EventRegistration::create([
            'event_id' => $event2->id,
            'name' => 'Dwi Prasetyo',
            'email' => 'dwi@gmail.com',
            'phone' => '085788993344',
            'organization' => 'Penulis Muda Indonesia',
            'status' => 'attended',
        ]);

        // 4. News (Articles)
        News::create([
            'title' => 'Menatap Masa Depan: Pemuda dan Tantangan Bonus Demografi',
            'slug' => 'menatap-masa-depan-pemuda-dan-tantangan-bonus-demografi',
            'content' => '<p>Indonesia akan menghadapi puncak bonus demografi pada dekade ini. Masa di mana jumlah usia produktif jauh lebih besar dibanding usia non-produktif merupakan peluang emas sekaligus tantangan besar.</p><p>Generasi Emas Berkarya (GEMAR) hadir untuk merespon fenomena ini dengan memfasilitasi pengembangan kapasitas kepemimpinan anak muda agar tangguh dan berdaya saing.</p>',
            'author_id' => $authorId,
            'status' => 'published',
            'published_at' => now()->subDays(3),
        ]);

        News::create([
            'title' => 'Buku Janji Matahari Batch 2 Resmi Diluncurkan',
            'slug' => 'buku-janji-matahari-batch-2-resmi-diluncurkan',
            'content' => '<p>Buku antologi tulisan pemuda bertajuk "Janji Matahari" telah resmi diluncurkan secara luring dan daring. Karya ini menghimpun puluhan tulisan inspiratif tentang kontribusi anak muda bagi lingkungannya.</p><p>Melalui buku ini, GEMAR berharap gagasan-gagasan perubahan yang dituangkan oleh penulis muda dapat dibaca secara luas dan menginspirasi pembaca lainnya.</p>',
            'author_id' => $authorId,
            'status' => 'published',
            'published_at' => now()->subDays(10),
        ]);

        // 5. Galleries (YouTube links from Google Sites reference)
        // Kegiatan Sosial
        Gallery::create([
            'title' => 'Kegiatan Sosial GEMAR Indonesia 1',
            'type' => 'video',
            'file_path_or_url' => 'https://www.youtube.com/embed/-vUDtcsPuuY',
            'is_featured' => true,
        ]);
        Gallery::create([
            'title' => 'Dokumentasi Aksi Sosial GEMAR',
            'type' => 'video',
            'file_path_or_url' => 'https://www.youtube.com/embed/AZ4Oork1jMI',
            'is_featured' => false,
        ]);
        // Program Tahunan
        Gallery::create([
            'title' => 'Annual Program GEMAR Highlight',
            'type' => 'video',
            'file_path_or_url' => 'https://www.youtube.com/embed/MqHbEnje-HY',
            'is_featured' => true,
        ]);
        // Alumni
        Gallery::create([
            'title' => 'Testimoni Alumni GEMAR 2022',
            'type' => 'video',
            'file_path_or_url' => 'https://www.youtube.com/embed/plC_tRmdsVs',
            'is_featured' => false,
        ]);
        // Static Photos (placeholder paths)
        Gallery::create([
            'title' => 'Buku Antologi Janji Matahari',
            'type' => 'photo',
            'file_path_or_url' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=800',
            'is_featured' => true,
        ]);
        Gallery::create([
            'title' => 'Buku Antologi Ombak Inspirasi',
            'type' => 'photo',
            'file_path_or_url' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=800',
            'is_featured' => false,
        ]);

        // 6. Products (UMKM Marketplace)
        Product::create([
            'name' => 'Buku Janji Matahari (Edisi Cetak)',
            'slug' => 'buku-janji-matahari-edisi-cetak',
            'photo' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=800',
            'description' => 'Buku antologi Batch 2 berisi kumpulan tulisan inspiratif dari pemuda-pemudi terbaik bangsa yang tergabung dalam GEMAR Indonesia.',
            'price' => 75000.00,
            'whatsapp_link' => 'https://wa.me/6282112345678?text=Halo%20GEMAR%2C%20saya%20tertarik%20dengan%20produk%20UMKM%20%22Buku%20Janji%20Matahari%20(Edisi%20Cetak)%22%20yang%20dijual%20seharga%20Rp%2075.000%2C00.%20Bagaimana%20cara%20pemesanannya%3F',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Buku Ombak Inspirasi (Edisi Cetak)',
            'slug' => 'buku-ombak-inspirasi-edisi-cetak',
            'photo' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=800',
            'description' => 'Buku antologi Batch 3 berisi kumpulan tulisan esai kepemimpinan dan cerita pengabdian masyarakat di berbagai wilayah Indonesia.',
            'price' => 80000.00,
            'whatsapp_link' => 'https://wa.me/6282112345678?text=Halo%20GEMAR%2C%20saya%20tertarik%20dengan%20produk%20UMKM%20%22Buku%20Ombak%20Inspirasi%20(Edisi%20Cetak)%22%20yang%20dijual%20seharga%20Rp%2080.000%2C00.%20Bagaimana%20cara%20pemesanannya%3F',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'T-Shirt Official GEMAR Indonesia - Hitam',
            'slug' => 't-shirt-official-gemar-indonesia-hitam',
            'photo' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&q=80&w=800',
            'description' => 'Kaos resmi Generasi Emas Berkarya berbahan Katun Bambu Premium yang dingin, lembut, dan menyerap keringat. Setiap pembelian berkontribusi pada donasi aksi sosial.',
            'price' => 110000.00,
            'whatsapp_link' => 'https://wa.me/6282112345678?text=Halo%20GEMAR%2C%20saya%20tertarik%20dengan%20produk%20UMKM%20%22T-Shirt%20Official%20GEMAR%20Indonesia%20-%20Hitam%22%20yang%20dijual%20seharga%20Rp%20110.000%2C00.%20Bagaimana%20cara%20pemesanannya%3F',
            'is_active' => true,
        ]);

        // 7. Volunteers
        Volunteer::create([
            'name' => 'Fadel Muhammad',
            'email' => 'fadel@gmail.com',
            'phone' => '087811223344',
            'address' => 'Jl. Merdeka No. 12, Bandung',
            'motivation' => 'Ingin berkontribusi nyata menyebarkan semangat literasi di kalangan anak muda Indonesia serta menambah jejaring kepemimpinan.',
            'cv_path' => null,
            'status' => 'pending',
        ]);

        // 8. Donation Campaigns
        $camp1 = DonationCampaign::create([
            'title' => 'Penggalangan Dana Aksi Sosial GEMAR 2026',
            'slug' => 'penggalangan-dana-aksi-sosial-gemar-2026',
            'description' => 'Bantu kami untuk mendanai aksi sosial pembagian buku bacaan sekolah dasar di daerah terpencil dan penyediaan fasilitas air bersih di desa dampingan.',
            'photo' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800',
            'target_amount' => 50000000.00,
            'raised_amount' => 15500000.00,
            'status' => 'active',
            'end_date' => now()->addMonths(3),
        ]);

        $camp2 = DonationCampaign::create([
            'title' => 'Beasiswa Pelatihan Kepemimpinan Pemuda Desa',
            'slug' => 'beasiswa-pelatihan-kepemimpinan-pemuda-desa',
            'description' => 'Dana yang terkumpul akan dialokasikan sebagai beasiswa penuh transportasi dan akomodasi pemuda desa untuk mengikuti Forum & Coaching Kepemimpinan GEMAR.',
            'photo' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=800',
            'target_amount' => 25000000.00,
            'raised_amount' => 8000000.00,
            'status' => 'active',
            'end_date' => now()->addMonths(2),
        ]);

        // 9. Donations
        Donation::create([
            'campaign_id' => $camp1->id,
            'contributor_name' => 'Hamba Allah',
            'contributor_email' => 'anonymous@gemar.org',
            'contributor_phone' => null,
            'amount' => 500000.00,
            'payment_method' => 'bank_transfer',
            'bank_name' => 'BCA',
            'proof_of_payment' => null,
            'status' => 'verified',
        ]);
        Donation::create([
            'campaign_id' => $camp1->id,
            'contributor_name' => 'Yudhi Prasetyo',
            'contributor_email' => 'yudhi@gmail.com',
            'contributor_phone' => '081212341234',
            'amount' => 1000000.00,
            'payment_method' => 'qris',
            'bank_name' => 'Gopay',
            'proof_of_payment' => null,
            'status' => 'verified',
        ]);
        Donation::create([
            'campaign_id' => $camp2->id,
            'contributor_name' => 'Dewi Lestari',
            'contributor_email' => 'dewi@gmail.com',
            'contributor_phone' => '081313131313',
            'amount' => 250000.00,
            'payment_method' => 'bank_transfer',
            'bank_name' => 'Mandiri',
            'proof_of_payment' => 'proofs/proof-mock.jpg',
            'status' => 'pending',
        ]);

        // 10. Partners
        Partner::create([
            'name' => 'Beyond Success (John C. Maxwell)',
            'logo' => 'https://images.unsplash.com/photo-1560179707-f14e90ef3623?auto=format&fit=crop&q=80&w=300',
            'website_url' => 'https://www.johnmaxwellgroup.com',
            'is_active' => true,
        ]);
        Partner::create([
            'name' => 'Kementerian Kepemudaan dan Olahraga',
            'logo' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=300',
            'website_url' => 'https://kemenpora.go.id',
            'is_active' => true,
        ]);

        // 11. Testimonials
        Testimonial::create([
            'client_name' => 'Indra Wijaya',
            'role_or_title' => 'Alumni Batch 1 & Mahasiswa',
            'quote' => 'GEMAR merubah hidup saya. Dari seseorang yang pasif, program Coaching Kepemimpinannya mengajari saya berempati dan meluncurkan proyek sosial mandiri di desa saya.',
            'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200',
            'rating' => 5,
        ]);
        Testimonial::create([
            'client_name' => 'Sarah Amanda',
            'role_or_title' => 'Penulis Buku Antologi Batch 2',
            'quote' => 'Buku Janji Matahari mewadahi mimpi kami para penulis muda. Dukungan mentor kepenulisan GEMAR membantu tulisan saya terbit dan dibaca publik nasional.',
            'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=200',
            'rating' => 5,
        ]);

        // 12. Banners (Hero slides)
        Banner::create([
            'title' => 'Mempersiapkan Generasi Peduli Bonus Demografi',
            'subtitle' => 'Bersama kita menginspirasi, melatih kepemimpinan, dan berkarya sosial demi masa depan Indonesia.',
            'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&q=80&w=1920',
            'cta_link' => '/campaigns',
            'cta_text' => 'Bantu Donasi',
            'order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Forum GEMAR Batch 3 - 2026 x Beyond Success',
            'subtitle' => 'Kolaborasi membentuk kepemimpinan unggul bersama Beyond Success dari John C. Maxwell.',
            'image' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&q=80&w=1920',
            'cta_link' => '/register-volunteer',
            'cta_text' => 'Gabung Relawan',
            'is_active' => true,
        ]);

        // 13. Team Members (Organizational structure)
        TeamMember::create([
            'name' => 'Rinaldi Prasetya, M.A.',
            'position' => 'Ketua Umum / Pendiri',
            'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=200',
            'category' => 'founder',
            'order' => 1,
            'is_active' => true,
        ]);

        TeamMember::create([
            'name' => 'Nadia Safira, S.Hum.',
            'position' => 'Sekretaris & Operasional',
            'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200',
            'category' => 'staff',
            'order' => 2,
            'is_active' => true,
        ]);

        TeamMember::create([
            'name' => 'Dedy Kurniawan, S.E.',
            'position' => 'Bendahara & Finansial',
            'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200',
            'category' => 'staff',
            'order' => 3,
            'is_active' => true,
        ]);

        TeamMember::create([
            'name' => 'Amanda Clarissa, B.A.',
            'position' => 'Kordinator Program & Event',
            'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200',
            'category' => 'staff',
            'order' => 4,
            'is_active' => true,
        ]);

        // ==================== NEW MODULES SEED DATA ====================

        // 14. Seed Users for Members
        $userMember1 = User::firstOrCreate([
            'email' => 'member1@gemar.org',
        ], [
            'name' => 'Budi Santoso',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        $userMember2 = User::firstOrCreate([
            'email' => 'member2@gemar.org',
        ], [
            'name' => 'Citra Lestari',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        $userMember3 = User::firstOrCreate([
            'email' => 'member3@gemar.org',
        ], [
            'name' => 'Doni Irawan',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // 15. Seed Members
        $member1 = \App\Models\Member::create([
            'user_id' => $userMember1->id,
            'full_name' => 'Budi Santoso',
            'phone' => '081299887766',
            'birth_date' => '2001-05-15',
            'age' => 25,
            'gender' => 'Laki-laki',
            'institution' => 'Universitas Indonesia',
            'province' => 'Jawa Barat',
            'city_domicile' => 'Depok',
            'proof_link' => 'https://instagram.com/p/ExampleProof1',
            'proof_image' => null,
            'is_instagram_followed' => true,
            'status' => 'approved',
        ]);

        $member2 = \App\Models\Member::create([
            'user_id' => $userMember2->id,
            'full_name' => 'Citra Lestari',
            'phone' => '081377889900',
            'birth_date' => '2003-09-22',
            'age' => 22,
            'gender' => 'Perempuan',
            'institution' => 'BEM UNJ',
            'province' => 'DKI Jakarta',
            'city_domicile' => 'Jakarta Timur',
            'proof_link' => 'https://instagram.com/p/ExampleProof2',
            'proof_image' => null,
            'is_instagram_followed' => true,
            'status' => 'pending',
        ]);

        $member3 = \App\Models\Member::create([
            'user_id' => $userMember3->id,
            'full_name' => 'Doni Irawan',
            'phone' => '085788993344',
            'birth_date' => '2002-12-10',
            'age' => 23,
            'gender' => 'Laki-laki',
            'institution' => 'Universitas Diponegoro',
            'province' => 'Jawa Tengah',
            'city_domicile' => 'Semarang',
            'proof_link' => null,
            'proof_image' => 'proofs/mock-ktp.jpg',
            'is_instagram_followed' => true,
            'status' => 'rejected',
            'admin_notes' => 'Bukti gambar blur dan tidak terbaca. Silakan unggah bukti yang lebih jelas.',
        ]);

        // 16. Seed WhatsApp Group Link Setting
        \App\Models\Setting::set('whatsapp_group_link', 'https://chat.whatsapp.com/GemarOfficialBatch3');

        // Log the initial link creation
        \App\Models\WaGroupLinkLog::create([
            'old_link' => null,
            'new_link' => 'https://chat.whatsapp.com/GemarOfficialBatch3',
            'changed_by' => $authorId,
        ]);

        // 17. Seed Learning Categories
        $catSoal = \App\Models\LearningCategory::create(['name' => 'Soal Latihan', 'slug' => 'soal-latihan']);
        $catInspirasi = \App\Models\LearningCategory::create(['name' => 'Konten Inspirasi', 'slug' => 'konten-inspirasi']);
        $catVideo = \App\Models\LearningCategory::create(['name' => 'Video Rekaman', 'slug' => 'video-rekaman']);

        // 18. Seed Learning Contents
        \App\Models\LearningContent::create([
            'category_id' => $catSoal->id,
            'title' => 'Latihan Soal Tes Potensi Akademik (TPA) Pemimpin Muda',
            'slug' => 'latihan-soal-tes-potensi-akademik-tpa-pemimpin-muda',
            'content_type' => 'soal',
            'body' => 'Silakan unduh dokumen soal latihan di bawah ini untuk mempersiapkan tes potensi kepemimpinan Anda.',
            'file_path' => 'contents/Latihan_TPA_Batch3.pdf',
            'status' => 'published',
            'published_at' => now(),
            'sort_order' => 1,
        ]);

        \App\Models\LearningContent::create([
            'category_id' => $catInspirasi->id,
            'title' => 'Pentingnya Integritas dalam Memimpin Organisasi Pemuda',
            'slug' => 'pentingnya-integritas-dalam-memimpin-organisasi-pemuda',
            'content_type' => 'inspirasi',
            'body' => '<p>Integritas adalah keselarasan antara perkataan, pikiran, dan tindakan seseorang. Bagi pemimpin muda, menjaga integritas adalah fondasi utama kepercayaan tim...</p>',
            'status' => 'published',
            'published_at' => now()->subDays(1),
            'sort_order' => 1,
        ]);

        \App\Models\LearningContent::create([
            'category_id' => $catVideo->id,
            'title' => 'Coaching Kepemimpinan: Menemukan Potensi Diri (Beyond Success)',
            'slug' => 'coaching-kepemimpinan-menemukan-potensi-diri-beyond-success',
            'content_type' => 'video',
            'body' => 'Rekaman video sesi coaching kepemimpinan dari pemateri John C. Maxwell Beyond Success.',
            'link_url' => 'https://www.youtube.com/embed/-vUDtcsPuuY',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'sort_order' => 1,
        ]);

        // 19. Seed Batches
        $batch1 = \App\Models\Batch::create([
            'name' => 'Program Pemimpin Muda GEMAR Batch 3',
            'slug' => 'program-pemimpin-muda-gemar-batch-3',
            'description' => 'Program Batch Learning akselerasi kepemimpinan bagi pemuda berkarakter nasional.',
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(20),
            'quota' => 100,
            'status' => 'ongoing',
            'passing_grade' => 70.0,
        ]);

        $batch2 = \App\Models\Batch::create([
            'name' => 'Program Penulis Buku Inspiratif Batch 4',
            'slug' => 'program-penulis-buku-inspiratif-batch-4',
            'description' => 'Program menulis kreatif buku antologi inspiratif Yayasan Gemar.',
            'start_date' => now()->addDays(30),
            'end_date' => now()->addDays(90),
            'quota' => 50,
            'status' => 'upcoming',
            'passing_grade' => 75.0,
        ]);

        // 20. Seed Batch Sessions
        $sess1 = \App\Models\BatchSession::create([
            'batch_id' => $batch1->id,
            'name' => 'Sesi 1: Karakter Pemimpin Sejati',
            'session_date' => now()->subDays(8),
            'description' => 'Mempelajari pilar-pilar karakter pemimpin berintegritas.',
            'max_score' => 30.0,
        ]);

        $sess2 = \App\Models\BatchSession::create([
            'batch_id' => $batch1->id,
            'name' => 'Sesi 2: Strategi Beyond Success',
            'session_date' => now()->subDays(4),
            'description' => 'Penerapan nilai Maxwell Leadership untuk kemajuan individu.',
            'max_score' => 40.0,
        ]);

        $sess3 = \App\Models\BatchSession::create([
            'batch_id' => $batch1->id,
            'name' => 'Sesi 3: Proposal Proyek Sosial',
            'session_date' => now()->addDays(10),
            'description' => 'Penyusunan proposal aksi sosial kemasyarakatan.',
            'max_score' => 30.0,
        ]);

        // 21. Seed Participant
        $participant1 = \App\Models\BatchParticipant::create([
            'batch_id' => $batch1->id,
            'member_id' => $member1->id,
            'registration_status' => 'registered',
            'total_score' => 0.0,
            'is_passed' => false,
        ]);

        // 22. Seed Scores
        \App\Models\SessionScore::create([
            'batch_participant_id' => $participant1->id,
            'batch_session_id' => $sess1->id,
            'score' => 25.0,
        ]);

        \App\Models\SessionScore::create([
            'batch_participant_id' => $participant1->id,
            'batch_session_id' => $sess2->id,
            'score' => 38.0,
        ]);

        \App\Models\SessionScore::create([
            'batch_participant_id' => $participant1->id,
            'batch_session_id' => $sess3->id,
            'score' => 20.0,
        ]);

        // Recalculate scores to update totals and graduation status
        $participant1->recalculateScores();

        // Give participant 1 a dummy certificate since they passed (total 83.0 >= passing 70.0)
        $participant1->update([
            'certificate_link' => 'https://drive.google.com/file/d/ExampleCertificateID/view',
        ]);

        // 23. Seed Assignments
        $assign1 = \App\Models\BatchAssignment::create([
            'batch_id' => $batch1->id,
            'title' => 'Tugas 1: Analisis Kepemimpinan Tokoh Bangsa',
            'description' => 'Pilihlah salah satu tokoh pemimpin nasional Indonesia (misal: Ir. Soekarno, B.J. Habibie, KH. Abdurrahman Wahid) dan analisis gaya kepemimpinan mereka berdasarkan materi sesi 1. Kerjakan dalam bentuk esai minimal 500 kata. Lampirkan link dokumen/drive atau unggah berkas PDF.',
            'due_date' => now()->addDays(3),
        ]);

        $assign2 = \App\Models\BatchAssignment::create([
            'batch_id' => $batch1->id,
            'title' => 'Tugas 2: Proposal Ide Rencana Aksi Sosial',
            'description' => 'Buat proposal sederhana ide rencana aksi sosial kemanusiaan untuk lingkungan sekitar Anda. Proposal harus memuat: Latar Belakang, Tujuan, Sasaran Kegiatan, Rencana Anggaran, dan Timeline Pelaksanaan.',
            'due_date' => now()->addDays(7),
        ]);

        // 24. Seed Submissions
        \App\Models\AssignmentSubmission::create([
            'batch_assignment_id' => $assign1->id,
            'batch_participant_id' => $participant1->id,
            'submitted_text' => 'Saya menganalisis kepemimpinan Presiden B.J. Habibie. Beliau menerapkan gaya kepemimpinan demokratis dan transformasional, memicu kebebasan pers, dan restrukturisasi ekonomi Indonesia pasca reformasi.',
            'submitted_link' => 'https://docs.google.com/document/d/mock-essay-presiden-habibie/edit',
            'score' => 88.0,
            'feedback' => 'Analisis esai sangat tajam dan komprehensif. Struktur penulisan rapi dan referensi data yang disajikan sangat solid. Pertahankan prestasi Anda!',
            'status' => 'graded',
        ]);
    }
}

