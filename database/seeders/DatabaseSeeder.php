<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::updateOrCreate(
            ['email' => 'admin@motoguide.test'],
            [
                'name' => 'Admin MotoGuide',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $guides = [
            [
                'category' => 'Oli Mesin',
                'title' => 'Kapan dan bagaimana mengganti oli mesin motor',
                'content' => "Oli melumasi komponen mesin, membantu membawa panas, dan menangkap kotoran halus. Oli yang sudah menurun kualitasnya tidak lagi melindungi mesin sebaik oli baru.\n\nPeriksa jadwal penggantian pada buku manual motor. Interval dapat berbeda menurut tipe mesin, jarak tempuh, kondisi lalu lintas, beban, dan cara berkendara. Jika motor sering dipakai untuk perjalanan pendek atau macet, ikuti petunjuk perawatan untuk pemakaian berat.\n\nGunakan jenis dan tingkat kekentalan oli yang direkomendasikan pabrikan. Saat mengganti, tempatkan motor dengan stabil, tampung oli bekas di wadah tertutup, lalu isi sesuai kapasitas pada manual. Jangan mengisi berlebihan. Periksa level melalui dipstick atau kaca intip dengan prosedur yang benar untuk model motor Anda.\n\nBuang oli bekas ke bengkel atau fasilitas pengumpulan limbah, bukan ke tanah atau saluran air. Setelah penggantian, periksa kebocoran dan catat tanggal serta kilometer servis berikutnya.",
            ],
            [
                'category' => 'CVT',
                'title' => 'Perawatan CVT motor matik agar tarikan tetap halus',
                'content' => "CVT meneruskan tenaga mesin ke roda belakang melalui sabuk dan puli. Debu kampas, air, serta komponen yang aus bisa menyebabkan tarikan bergetar, suara tidak biasa, atau tenaga terasa tertahan.\n\nJadwalkan pemeriksaan CVT sesuai buku manual dan kondisi pemakaian. Minta teknisi memeriksa sabuk, roller, kampas kopling, rumah CVT, dan kondisi seal. Waktu penggantian sabuk atau roller berbeda antar-model, jadi gunakan spesifikasi pabrikan dan jangan menunggu sampai sabuk putus.\n\nHindari mencuci area CVT dengan semprotan bertekanan tinggi dan jangan mengoleskan pelumas pada sabuk atau permukaan puli. Komponen tersebut dirancang bekerja dalam keadaan kering. Jika motor terendam banjir atau CVT mengeluarkan bunyi berdecit dan getaran kuat, hentikan pemakaian dan periksakan ke bengkel.\n\nCatat jarak tempuh setiap pemeriksaan. Servis CVT yang bersih dan sesuai jadwal membantu performa tetap konsisten, tetapi pembongkaran sebaiknya dilakukan teknisi dengan alat yang tepat.",
            ],
            [
                'category' => 'Rantai dan Gear',
                'title' => 'Membersihkan dan menyetel rantai motor dengan benar',
                'content' => "Rantai yang kering, kotor, atau terlalu kencang mempercepat keausan rantai dan gear. Periksa kekencangan serta kondisi rantai secara berkala sesuai jadwal di buku manual, terutama setelah berkendara saat hujan atau melewati jalan berdebu.\n\nPosisikan motor dengan aman dan mesin dalam keadaan mati. Ukur gerak bebas rantai pada titik dan posisi motor yang ditentukan pabrikan. Jangan menyetel berdasarkan perkiraan: setiap model memiliki angka kekenduran dan prosedur pengukuran yang berbeda. Putar roda perlahan untuk menemukan bagian rantai yang paling kencang.\n\nBersihkan dengan sikat lembut dan cairan pembersih yang sesuai untuk jenis rantai. Setelah kering, gunakan pelumas rantai yang direkomendasikan dan lap kelebihannya. Jauhkan tangan, kain, dan alat dari rantai saat roda bergerak; jangan menyalakan mesin untuk memutar roda saat membersihkan.\n\nPeriksa mata rantai yang kaku, karat, atau aus serta gigi gear yang runcing. Ganti rantai dan gear bersama-sama bila sudah aus. Jika ragu menyetel roda belakang agar tetap sejajar, serahkan pekerjaan kepada teknisi.",
            ],
            [
                'category' => 'Sistem Pengereman',
                'title' => 'Mengenali tanda rem motor perlu diperiksa',
                'content' => "Rem harus bekerja konsisten dan terasa dapat diprediksi. Perhatikan perubahan jarak pengereman, tuas yang terasa terlalu dalam atau lunak, pedal yang berubah, getaran, bunyi gesekan, serta lampu peringatan rem. Tanda-tanda ini perlu diperiksa sebelum perjalanan berikutnya.\n\nPeriksa ketebalan kampas melalui indikator yang tersedia dan amati level minyak rem melalui reservoir tanpa membuka sistem. Gunakan hanya spesifikasi minyak rem yang tercantum pada tutup reservoir atau buku manual. Minyak rem dapat merusak cat, sehingga tumpahan harus ditangani segera sesuai petunjuk produk.\n\nJangan menambah minyak rem untuk menutupi kampas yang menipis atau kebocoran. Jangan mencampur jenis minyak rem, menyentuh permukaan cakram dengan pelumas, atau membongkar sistem hidrolik tanpa keterampilan dan alat yang sesuai. Kebocoran, kampas sangat tipis, atau rem yang tidak pakem harus ditangani teknisi.\n\nSetelah servis rem, lakukan pengujian dengan kecepatan rendah di area aman sebelum kembali ke lalu lintas. Jika rem mendadak kehilangan daya, kurangi kecepatan dengan aman dan jangan lanjut berkendara.",
            ],
            [
                'category' => 'Ban',
                'title' => 'Memeriksa tekanan dan kondisi ban motor',
                'content' => "Ban adalah satu-satunya bagian motor yang menyentuh jalan. Tekanan yang tidak sesuai dapat mengurangi kendali, mempercepat keausan, dan meningkatkan risiko kerusakan. Ukur tekanan saat ban dingin dengan pengukur yang baik, lalu sesuaikan dengan angka pada buku manual atau label motor.\n\nJangan memakai angka maksimum pada dinding ban sebagai tekanan harian kecuali pabrikan motor memang menetapkannya. Periksa tekanan lebih sering saat membawa penumpang atau barang, dengan mengikuti rekomendasi khusus beban. Pasang kembali tutup pentil setelah pemeriksaan.\n\nPeriksa pola tapak, indikator keausan, retak, benjol, benda asing, dan kebocoran. Ban yang mencapai indikator keausan atau rusak perlu diganti; jangan menambal area yang tidak diizinkan pabrikan. Pastikan ukuran, indeks beban, dan tipe ban sesuai spesifikasi motor.\n\nSetelah mengganti ban, ikuti anjuran masa adaptasi dari produsen dan berkendara hati-hati. Jika tekanan sering turun atau terlihat kerusakan, minta pemeriksaan bengkel sebelum motor digunakan lagi.",
            ],
            [
                'category' => 'Aki',
                'title' => 'Menjaga aki motor tetap sehat dan siap digunakan',
                'content' => "Aki memasok daya untuk starter, lampu, dan perangkat listrik. Starter yang lambat, lampu meredup, klakson melemah, atau motor lama tidak digunakan dapat menjadi tanda aki atau sistem pengisian perlu diperiksa.\n\nPastikan terminal aki bersih, kencang, dan tidak berkarat. Matikan kontak sebelum melakukan pemeriksaan. Pada aki yang dapat diservis, ikuti petunjuk pabrikan untuk memeriksa elektrolit; jangan membuka aki tertutup. Gunakan sarung tangan dan pelindung mata jika menangani aki, serta hindari api dan percikan.\n\nJika mengisi daya, pilih charger yang kompatibel dengan tipe aki dan ikuti petunjuk alat. Jangan membalik polaritas. Untuk melepas aki, umumnya terminal negatif dilepas lebih dahulu; saat memasang, terminal positif dipasang lebih dahulu, tetapi selalu ikuti manual model Anda.\n\nMotor yang jarang digunakan dapat membutuhkan pengisi daya pemelihara yang sesuai. Bila aki cepat tekor setelah diganti atau sistem pengisian dicurigai bermasalah, minta teknisi menguji aki dan kelistrikan.",
            ],
            [
                'category' => 'Busi',
                'title' => 'Kapan busi perlu dibersihkan atau diganti',
                'content' => "Busi membantu menyalakan campuran udara dan bahan bakar. Sulit distarter, mesin tersendat, atau konsumsi bahan bakar berubah dapat memiliki banyak penyebab; busi hanyalah salah satu komponen yang perlu diperiksa.\n\nIkuti interval pemeriksaan dan penggantian pada buku manual. Gunakan tipe busi dan celah elektroda sesuai spesifikasi motor. Busi yang salah dapat menyebabkan mesin tidak bekerja optimal atau rusak. Pemeriksaan dilakukan saat mesin dingin agar ulir kepala silinder tidak mudah rusak.\n\nPerhatikan kondisi elektroda, kerak, retak pada isolator, dan tanda oli atau bahan bakar berlebih. Jangan mengikis atau menyetel elektroda busi iridium kecuali produsen mengizinkan. Saat memasang, gunakan torsi dan prosedur yang ditentukan; pemasangan terlalu kencang dapat merusak ulir.\n\nJika busi baru cepat menghitam atau mesin tetap bermasalah, periksakan sistem pengapian, bahan bakar, dan kondisi mesin ke teknisi. Jangan mendiagnosis kerusakan hanya dari warna busi.",
            ],
            [
                'category' => 'Filter Udara',
                'title' => 'Memeriksa filter udara dan menjaga aliran udara mesin',
                'content' => "Filter udara menahan debu agar tidak masuk ke ruang mesin. Filter yang tersumbat dapat mengganggu performa, sedangkan filter yang robek atau tidak terpasang rapat bisa membiarkan kotoran masuk.\n\nPeriksa filter pada interval dalam buku manual, dan lebih sering bila sering melewati jalan berdebu. Ikuti petunjuk khusus jenis filter motor Anda: elemen kertas umumnya diganti, sementara jenis busa tertentu dapat dibersihkan dan diberi pelumas khusus. Jangan mencuci atau meniup filter kertas dengan udara bertekanan kecuali produsen mengizinkan.\n\nSaat membuka rumah filter, pastikan kotoran tidak jatuh ke saluran masuk. Periksa seal, penutup, dan saluran pembuangan sesuai manual. Pasang kembali elemen dengan posisi yang benar dan pastikan rumah filter tertutup rapat sebelum motor dinyalakan.\n\nGanti filter yang rusak, basah karena terendam, atau sudah melewati batas perawatan. Jika motor kehilangan tenaga atau konsumsi bahan bakar berubah setelah perawatan, mintalah pemeriksaan menyeluruh di bengkel.",
            ],
        ];

        foreach ($guides as $guide) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($guide['category'])],
                ['name' => $guide['category']]
            );

            Article::updateOrCreate(
                ['slug' => Str::slug($guide['title'])],
                [
                    'category_id' => $category->id,
                    'title' => $guide['title'],
                    'content' => $guide['content'],
                ]
            );
        }
    }
}