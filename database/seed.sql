-- ============================================================
-- AnakAman - Data awal (seed)
-- Import SETELAH anakanaman_db.sql
-- ============================================================

-- Kolom tambahan untuk pembahasan kuis (ada di versi HTML lama)
ALTER TABLE `soal_kuis` ADD COLUMN IF NOT EXISTS `pembahasan` text DEFAULT NULL AFTER `jawaban_benar`;

-- ---------- MATERI ----------
INSERT INTO `materi` (`id_materi`,`judul`,`kategori`,`deskripsi`,`isi_materi`,`gambar`) VALUES
(1,'Bahaya Interaksi dengan Orang Asing dalam Game','Game Online','Kenali risiko komunikasi dengan pemain tidak dikenal dan cara mengajarkan anak menjaga diri.','<p>Game online menjadi salah satu aktivitas yang disukai anak karena memungkinkan mereka bermain, berkomunikasi, dan bekerja sama dengan pemain lain. Melalui fitur obrolan atau voice chat, anak dapat bertemu dengan teman baru dari berbagai daerah, bahkan dari negara lain.</p>

            <p>Meskipun dapat memberikan pengalaman yang menyenangkan, interaksi dengan orang yang belum dikenal juga memiliki risiko. Tidak semua pemain memiliki tujuan yang baik. Beberapa orang dapat memanfaatkan fitur komunikasi dalam game untuk mendekati anak dan memperoleh kepercayaan mereka.</p>

            <h3>Risiko yang Perlu Diketahui</h3>
            <p><strong>1. Penyalahgunaan informasi pribadi</strong></p>
            <p>Orang asing dapat menanyakan nama lengkap, alamat rumah, nomor telepon, nama sekolah, atau informasi lain yang seharusnya tidak dibagikan kepada orang yang belum dikenal.</p>

            <p><strong>2. Penipuan dengan hadiah dalam game</strong></p>
            <p>Anak mungkin ditawari item langka, mata uang virtual, atau hadiah gratis dengan syarat memberikan kata sandi, kode OTP, maupun informasi akun.</p>

            <p><strong>3. Ajakan berpindah ke aplikasi lain</strong></p>
            <p>Pelaku dapat mengajak anak melanjutkan percakapan melalui aplikasi pesan pribadi atau media sosial. Hal ini dapat membuat interaksi lebih sulit diawasi oleh orang tua.</p>

            <p><strong>4. Perilaku tidak pantas</strong></p>
            <p>Anak dapat menerima pesan yang mengandung kata-kata kasar, ancaman, permintaan foto pribadi, atau ajakan yang membuat mereka merasa tidak nyaman.</p>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Seorang pemain yang baru dikenal menawarkan hadiah item langka kepada anak. Pemain tersebut kemudian meminta anak memberikan ID akun, kata sandi, atau kode verifikasi dengan alasan untuk mengirimkan hadiah. Jika anak mengikuti permintaan tersebut, akun game mereka berisiko diambil alih.</p>

            <h3>Tanda-Tanda yang Perlu Diperhatikan</h3>
            <ul>
                <li>Anak sering berkomunikasi dengan pemain yang tidak dikenal.</li>
                <li>Anak terlihat menyembunyikan percakapan saat orang tua mendekat.</li>
                <li>Anak tiba-tiba merasa takut, sedih, atau marah setelah bermain.</li>
                <li>Anak meminta uang atau memberikan informasi akun karena tawaran pemain lain.</li>
            </ul>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Periksa fitur komunikasi dan pengaturan privasi pada game yang dimainkan anak.</li>
                <li>Ajarkan anak untuk tidak membagikan informasi pribadi, kata sandi, maupun kode OTP.</li>
                <li>Ingatkan anak agar tidak menerima ajakan bertemu langsung dari pemain yang hanya dikenal melalui game.</li>
                <li>Gunakan fitur blokir dan laporkan akun yang melakukan tindakan mencurigakan.</li>
                <li>Dampingi anak ketika bermain dan kenali game yang mereka gunakan.</li>
            </ul>

            <h3>Bagaimana Cara Berkomunikasi dengan Anak?</h3>
            <p>Orang tua sebaiknya tidak langsung melarang semua aktivitas bermain game. Cobalah bertanya tentang permainan yang disukai anak, siapa saja teman bermainnya, dan pengalaman yang mereka temui selama bermain.</p>

            <p>Tekankan bahwa anak boleh bercerita kapan saja jika ada pemain yang membuat mereka merasa takut atau tidak nyaman. Pastikan anak memahami bahwa mereka tidak akan dimarahi ketika melaporkan kejadian tersebut.</p>

            <p><strong>Ingat:</strong> Anak boleh berteman dan bermain secara online, tetapi tetap perlu memahami batasan dalam berinteraksi dengan orang yang belum dikenal.</p>',NULL),
(2,'Konten Tidak Pantas untuk Anak','YouTube','Memahami risiko konten yang tidak sesuai usia dan cara membatasi tontonan anak.','<p>YouTube menyediakan berbagai video yang dapat membantu anak belajar, mendapatkan hiburan, dan mengembangkan kreativitas. Anak dapat menemukan video edukasi, kartun, musik, eksperimen sederhana, hingga tutorial yang bermanfaat.</p>

            <p>Namun, tidak semua video yang tersedia sesuai dengan usia dan perkembangan anak. Meskipun sebuah video terlihat menarik dari judul atau gambar sampulnya, isi video tersebut belum tentu aman untuk ditonton.</p>

            <h3>Risiko yang Perlu Diketahui</h3>
            <p><strong>1. Konten kekerasan</strong></p>
            <p>Anak dapat menemukan adegan perkelahian, kekerasan, atau tindakan berbahaya yang belum sesuai dengan pemahaman dan perkembangan emosional mereka.</p>

            <p><strong>2. Bahasa dan perilaku tidak pantas</strong></p>
            <p>Beberapa video mengandung kata-kata kasar, penghinaan, perilaku tidak sopan, atau tindakan negatif yang berpotensi ditiru oleh anak.</p>

            <p><strong>3. Tantangan berbahaya</strong></p>
            <p>Konten tantangan tertentu dapat mendorong anak meniru tindakan yang berisiko menyebabkan cedera atau membahayakan keselamatan.</p>

            <p><strong>4. Rekomendasi video tanpa batas</strong></p>
            <p>Fitur rekomendasi dan pemutaran otomatis dapat membuat anak terus menonton video berikutnya. Akibatnya, anak mungkin menemukan konten yang tidak sesuai dengan usia mereka.</p>

            <p><strong>5. Penggunaan YouTube secara berlebihan</strong></p>
            <p>Menonton terlalu lama dapat mengurangi waktu anak untuk belajar, beraktivitas fisik, beristirahat, dan berinteraksi dengan keluarga.</p>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Anak sedang menonton video kartun. Setelah video selesai, YouTube menampilkan rekomendasi video lain dengan gambar yang menarik. Anak kemudian membuka video tersebut tanpa mengetahui bahwa isinya mengandung kekerasan atau perilaku yang tidak pantas.</p>

            <h3>Tanda-Tanda yang Perlu Diperhatikan</h3>
            <ul>
                <li>Anak sering menirukan kata-kata atau perilaku dari video yang ditonton.</li>
                <li>Anak menjadi sulit berhenti menonton meskipun waktu penggunaan sudah selesai.</li>
                <li>Anak terlihat gelisah atau takut setelah menonton video tertentu.</li>
                <li>Anak mulai mengakses video yang tidak sesuai dengan usianya.</li>
            </ul>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Gunakan YouTube Kids atau pengalaman YouTube yang diawasi sesuai usia dan kebutuhan anak.</li>
                <li>Atur pembatasan konten dan pengawasan keluarga melalui fitur yang tersedia.</li>
                <li>Periksa riwayat tontonan dan kenali jenis video yang sering ditonton anak.</li>
                <li>Matikan fitur pemutaran otomatis jika diperlukan.</li>
                <li>Tetapkan jadwal dan durasi menonton yang seimbang dengan kegiatan lainnya.</li>
                <li>Dampingi anak ketika menonton, terutama saat mereka masih berusia dini.</li>
            </ul>

            <h3>Bagaimana Cara Mendampingi Anak?</h3>
            <p>Orang tua dapat mengajak anak menonton bersama dan membicarakan isi video yang mereka lihat. Tanyakan apakah anak memahami pesan dari video tersebut dan apakah ada bagian yang membuat mereka bingung atau tidak nyaman.</p>

            <p>Jika anak menemukan video yang tidak pantas, jelaskan dengan tenang mengapa video tersebut tidak sesuai untuk mereka. Hindari menyalahkan anak karena menemukan konten tersebut.</p>

            <p><strong>Ingat:</strong> Pengawasan bukan hanya membatasi tontonan, tetapi juga membantu anak memahami cara memilih konten yang aman dan bermanfaat.</p>',NULL),
(3,'Melindungi Data Pribadi Anak di Internet','Privasi Digital','Ajarkan anak untuk tidak membagikan alamat, nomor telepon, dan informasi pribadi.','<p>Data pribadi merupakan informasi yang dapat digunakan untuk mengenali atau mengidentifikasi seseorang. Dalam aktivitas sehari-hari, anak sering menggunakan internet untuk bermain game, belajar, menonton video, dan berkomunikasi.</p>

            <p>Tanpa disadari, aktivitas tersebut dapat membuat anak membagikan informasi pribadi melalui formulir pendaftaran, media sosial, permainan online, atau percakapan dengan orang lain.</p>

            <p>Oleh karena itu, anak perlu memahami bahwa tidak semua informasi boleh dibagikan secara bebas di internet. Informasi yang terlihat sederhana dapat dimanfaatkan oleh pihak yang tidak bertanggung jawab.</p>

            <h3>Contoh Data Pribadi Anak</h3>
            <ul>
                <li>Nama lengkap dan tanggal lahir.</li>
                <li>Alamat rumah dan lokasi tempat tinggal.</li>
                <li>Nomor telepon pribadi atau keluarga.</li>
                <li>Nama sekolah dan informasi kegiatan sehari-hari.</li>
                <li>Foto kartu identitas atau dokumen keluarga.</li>
                <li>Lokasi terkini dan informasi keberadaan anak.</li>
                <li>Kata sandi dan kode OTP akun.</li>
            </ul>

            <h3>Risiko Jika Data Pribadi Tidak Terlindungi</h3>
            <p><strong>1. Penyalahgunaan identitas</strong></p>
            <p>Informasi pribadi dapat digunakan oleh orang lain untuk menyamar sebagai anak atau menggunakan identitasnya tanpa izin.</p>

            <p><strong>2. Penipuan dan pencurian akun</strong></p>
            <p>Informasi akun yang dibagikan kepada orang lain dapat dimanfaatkan untuk mengambil alih akun game, media sosial, atau layanan digital lainnya.</p>

            <p><strong>3. Penyebaran informasi tanpa izin</strong></p>
            <p>Foto, video, atau informasi pribadi yang sudah diunggah ke internet dapat disimpan, disalin, dan disebarkan kembali oleh orang lain tanpa persetujuan pemiliknya.</p>

            <p><strong>4. Risiko keamanan di dunia nyata</strong></p>
            <p>Informasi mengenai alamat, sekolah, atau lokasi anak dapat membuat keberadaan dan kebiasaan mereka lebih mudah diketahui oleh orang yang tidak dikenal.</p>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Anak mengikuti sebuah kuis online yang menawarkan hadiah menarik. Untuk mengikuti kuis tersebut, anak diminta mengisi nama lengkap, alamat rumah, nomor telepon, dan nama sekolah. Padahal, situs tersebut tidak jelas siapa pengelolanya dan bagaimana data peserta digunakan.</p>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Ajarkan anak untuk tidak membagikan data pribadi kepada orang yang tidak dikenal.</li>
                <li>Periksa pengaturan privasi akun media sosial dan game anak.</li>
                <li>Gunakan kata sandi yang kuat dan berbeda untuk setiap akun penting.</li>
                <li>Aktifkan verifikasi dua langkah jika tersedia.</li>
                <li>Hindari mengunggah foto yang memperlihatkan alamat rumah, seragam sekolah dengan identitas jelas, atau dokumen pribadi.</li>
                <li>Periksa izin akses aplikasi terhadap kamera, mikrofon, kontak, dan lokasi.</li>
                <li>Dampingi anak ketika diminta mengisi formulir atau membuat akun baru.</li>
            </ul>

            <h3>Ajarkan Anak Berpikir Sebelum Membagikan Informasi</h3>
            <p>Orang tua dapat memberikan contoh sederhana dengan mengajak anak membedakan informasi yang boleh dibagikan dan informasi yang harus dijaga. Misalnya, nama panggilan mungkin aman digunakan dalam beberapa situasi, tetapi alamat rumah dan kata sandi tidak boleh diberikan kepada orang asing.</p>

            <p>Jelaskan juga bahwa informasi yang sudah dibagikan di internet belum tentu mudah dihapus sepenuhnya. Karena itu, anak perlu membiasakan diri berpikir sebelum mengunggah foto, menulis komentar, atau mengisi data pada sebuah situs.</p>

            <p><strong>Ingat:</strong> Menjaga privasi bukan berarti anak tidak boleh menggunakan internet, melainkan membantu mereka memahami informasi apa yang aman untuk dibagikan dan apa yang harus dilindungi.</p>',NULL),
(4,'Mengenali Tanda Anak Mengalami Perundungan Online','Cyberbullying','Kenali perubahan perilaku anak dan cara memberikan pendampingan yang tepat.','<p>Cyberbullying atau perundungan siber merupakan tindakan menyakiti, mengintimidasi, mempermalukan, atau mengganggu seseorang melalui media digital. Tindakan ini dapat terjadi melalui media sosial, aplikasi pesan, game online, forum, maupun platform digital lainnya.</p>

            <p>Perundungan online dapat dilakukan dalam berbagai bentuk. Pelaku bisa mengirimkan pesan kasar, menyebarkan foto tanpa izin, membuat komentar yang merendahkan, atau mengajak orang lain untuk mengejek seseorang secara bersama-sama.</p>

            <p>Berbeda dengan perundungan secara langsung, cyberbullying dapat terjadi kapan saja selama anak masih terhubung dengan internet. Konten yang menyakitkan juga berpotensi menyebar dengan cepat dan dilihat oleh banyak orang.</p>

            <h3>Bentuk-Bentuk Cyberbullying</h3>
            <p><strong>1. Mengirim pesan yang menghina</strong></p>
            <p>Anak menerima pesan berisi ejekan, ancaman, kata-kata kasar, atau komentar yang sengaja dibuat untuk menyakiti perasaannya.</p>

            <p><strong>2. Mempermalukan melalui media sosial</strong></p>
            <p>Seseorang mengunggah foto, video, atau informasi tentang anak dengan tujuan mengejek dan mempermalukannya di hadapan orang lain.</p>

            <p><strong>3. Mengucilkan dari kelompok online</strong></p>
            <p>Anak sengaja dikeluarkan dari grup percakapan atau permainan, kemudian dijadikan bahan pembicaraan dan ejekan.</p>

            <p><strong>4. Menyebarkan informasi atau rumor</strong></p>
            <p>Pelaku menyebarkan informasi yang tidak benar mengenai anak untuk merusak hubungan pertemanan atau reputasinya.</p>

            <h3>Tanda-Tanda yang Perlu Diperhatikan</h3>
            <ul>
                <li>Anak terlihat sedih, marah, atau cemas setelah menggunakan HP.</li>
                <li>Anak tiba-tiba tidak ingin membuka media sosial atau bermain game.</li>
                <li>Anak menarik diri dari keluarga dan teman-temannya.</li>
                <li>Anak menjadi lebih tertutup ketika ditanya mengenai aktivitas online.</li>
                <li>Anak mengalami perubahan pola tidur atau kehilangan minat pada kegiatan yang sebelumnya disukai.</li>
                <li>Anak menunjukkan rasa takut ketika menerima notifikasi pesan.</li>
            </ul>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Seorang anak mengunggah foto di media sosial. Beberapa pengguna kemudian memberikan komentar yang mengejek penampilan anak tersebut. Tidak berhenti di situ, foto tersebut disebarkan ke grup lain dan dijadikan bahan lelucon. Anak akhirnya merasa malu dan tidak ingin lagi menggunakan media sosial.</p>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Dengarkan cerita anak dengan tenang dan jangan langsung menyalahkan mereka.</li>
                <li>Yakinkan anak bahwa mereka tidak harus menghadapi masalah tersebut sendirian.</li>
                <li>Simpan bukti berupa tangkapan layar, pesan, tautan, atau informasi akun pelaku.</li>
                <li>Gunakan fitur blokir dan laporkan akun yang melakukan perundungan.</li>
                <li>Jika melibatkan teman sekolah, pertimbangkan untuk berkomunikasi dengan pihak sekolah.</li>
                <li>Berikan dukungan emosional dan pertimbangkan bantuan profesional jika kondisi anak membutuhkan.</li>
            </ul>

            <h3>Hal yang Sebaiknya Tidak Dilakukan</h3>
            <p>Jangan langsung memarahi anak, mengambil perangkat secara tiba-tiba sebagai hukuman, atau memaksanya menceritakan kejadian di depan orang lain. Tindakan tersebut dapat membuat anak merasa bersalah dan enggan bercerita kembali.</p>

            <p>Orang tua juga sebaiknya tidak langsung membalas pelaku dengan ancaman atau komentar kasar. Fokus utama adalah melindungi anak, menyimpan bukti, dan menggunakan jalur pelaporan yang tepat.</p>

            <h3>Bangun Komunikasi yang Terbuka</h3>
            <p>Luangkan waktu untuk berbicara dengan anak mengenai pengalaman mereka di internet. Tanyakan bagaimana hubungan mereka dengan teman-teman online dan apakah pernah menerima pesan yang membuat tidak nyaman.</p>

            <p>Pastikan anak tahu bahwa meminta bantuan bukanlah tanda kelemahan. Dengan komunikasi yang terbuka, orang tua dapat lebih cepat mengenali masalah dan memberikan perlindungan yang dibutuhkan.</p>

            <p><strong>Ingat:</strong> Jangan menganggap perundungan online sebagai candaan biasa. Dampaknya terhadap perasaan dan kepercayaan diri anak tetap perlu diperhatikan.</p>',NULL),
(5,'Waspada Penipuan Top-Up dan Hadiah Game','Penipuan Digital','Kenali modus penipuan yang memanfaatkan hadiah virtual dan transaksi game.','<p>Game online sering menyediakan item khusus, mata uang virtual, skin, dan berbagai hadiah yang menarik bagi anak. Beberapa item tersebut dapat diperoleh melalui pembelian atau layanan top-up menggunakan uang sungguhan.</p>

            <p>Ketertarikan anak terhadap hadiah dan item dalam game dapat dimanfaatkan oleh pelaku penipuan. Mereka biasanya menawarkan hadiah gratis, harga top-up yang sangat murah, atau kesempatan mendapatkan item langka dengan cara yang terlihat mudah.</p>

            <h3>Modus Penipuan yang Sering Ditemui</h3>
            <p><strong>1. Tawaran hadiah gratis</strong></p>
            <p>Pelaku mengaku dapat memberikan item atau mata uang virtual secara gratis. Namun, anak diminta memberikan informasi akun sebagai syarat untuk menerima hadiah.</p>

            <p><strong>2. Top-up dengan harga tidak masuk akal</strong></p>
            <p>Pelaku menawarkan layanan top-up dengan harga jauh lebih murah dibandingkan layanan resmi. Setelah pembayaran dilakukan, item yang dijanjikan tidak pernah diterima.</p>

            <p><strong>3. Permintaan kode OTP</strong></p>
            <p>Pelaku meminta kode OTP dengan alasan untuk memverifikasi akun atau mengirim hadiah. Padahal, kode tersebut dapat digunakan untuk mengakses akun atau menyelesaikan transaksi tertentu.</p>

            <p><strong>4. Tautan hadiah palsu</strong></p>
            <p>Anak diarahkan membuka tautan yang menyerupai situs resmi game. Di dalamnya, anak diminta memasukkan nama pengguna, kata sandi, atau informasi lainnya.</p>

            <p><strong>5. Penipuan melalui akun palsu</strong></p>
            <p>Pelaku menggunakan nama dan foto yang menyerupai akun resmi game atau penyedia top-up untuk membuat penawarannya terlihat meyakinkan.</p>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Anak menerima pesan dari seseorang yang mengaku sebagai penyelenggara hadiah game. Orang tersebut mengatakan bahwa anak memenangkan sejumlah mata uang virtual, tetapi harus mengisi formulir melalui tautan tertentu dan memberikan kode OTP. Jika anak mengikuti instruksi tersebut, akun atau informasi keamanannya dapat disalahgunakan.</p>

            <h3>Ciri-Ciri Penawaran yang Mencurigakan</h3>
            <ul>
                <li>Menawarkan hadiah gratis dengan syarat memberikan kata sandi.</li>
                <li>Meminta kode OTP atau kode verifikasi akun.</li>
                <li>Menggunakan tautan yang tidak berasal dari situs resmi.</li>
                <li>Meminta pembayaran segera dengan alasan kesempatan terbatas.</li>
                <li>Menawarkan harga yang terlalu murah dan tidak masuk akal.</li>
                <li>Mendesak anak agar tidak memberitahukan transaksi kepada orang tua.</li>
            </ul>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Gunakan layanan pembelian dan top-up yang resmi atau direkomendasikan oleh penyedia game.</li>
                <li>Jangan pernah membagikan kata sandi dan kode OTP kepada siapa pun.</li>
                <li>Periksa alamat situs sebelum memasukkan informasi akun.</li>
                <li>Aktifkan pengamanan tambahan pada akun game dan akun pembayaran.</li>
                <li>Atur izin pembelian dalam aplikasi agar anak tidak dapat melakukan transaksi tanpa persetujuan.</li>
                <li>Periksa riwayat transaksi secara berkala.</li>
                <li>Ajarkan anak untuk bertanya kepada orang tua sebelum mengikuti penawaran yang mencurigakan.</li>
            </ul>

            <h3>Jika Anak Terlanjur Menjadi Korban</h3>
            <p>Segera amankan akun dengan mengganti kata sandi melalui aplikasi atau situs resmi. Jika akun menggunakan email atau nomor telepon yang sama dengan layanan lain, periksa juga keamanan akun tersebut.</p>

            <p>Apabila terjadi transaksi yang tidak dikenal, hubungi penyedia layanan pembayaran atau pihak bank terkait melalui saluran resmi. Simpan bukti transaksi, pesan, dan tautan yang digunakan pelaku untuk membantu proses pelaporan.</p>

            <h3>Bangun Kebiasaan Transaksi yang Aman</h3>
            <p>Orang tua dapat menjelaskan bahwa hadiah dalam game tidak selalu benar-benar gratis. Ajarkan anak untuk tidak mudah percaya pada tawaran yang menjanjikan keuntungan besar dalam waktu singkat.</p>

            <p>Buat kesepakatan bahwa setiap pembelian item, top-up, atau transaksi dalam game harus dibicarakan terlebih dahulu dengan orang tua.</p>

            <p><strong>Ingat:</strong> Kode OTP dan kata sandi bersifat rahasia. Tidak ada hadiah game yang mengharuskan anak menyerahkan informasi keamanan akunnya kepada orang lain.</p>',NULL),
(6,'Menggunakan Media Sosial dengan Aman','Media Sosial','Pelajari pengaturan privasi akun dan batasan penggunaan media sosial.','<p>Media sosial memungkinkan anak berkomunikasi dengan teman, membagikan pengalaman, mencari informasi, dan mengikuti berbagai kegiatan yang mereka sukai. Jika digunakan dengan tepat, media sosial dapat menjadi sarana untuk belajar dan mengembangkan kreativitas.</p>

            <p>Namun, penggunaan media sosial juga memiliki risiko yang perlu dipahami oleh anak dan orang tua. Anak mungkin belum sepenuhnya memahami bahwa setiap unggahan, komentar, dan interaksi di internet dapat meninggalkan jejak digital.</p>

            <h3>Risiko yang Perlu Diketahui</h3>
            <p><strong>1. Akun palsu dan penyamaran identitas</strong></p>
            <p>Orang lain dapat menggunakan foto dan nama yang menyerupai seseorang untuk membuat akun palsu. Akun tersebut mungkin digunakan untuk menipu, menghubungi anak, atau memperoleh informasi pribadi.</p>

            <p><strong>2. Penyebaran foto tanpa izin</strong></p>
            <p>Foto atau video yang diunggah anak dapat disimpan dan disebarkan kembali oleh pengguna lain tanpa persetujuan. Hal ini dapat menimbulkan rasa malu atau masalah privasi.</p>

            <p><strong>3. Komentar negatif dan perundungan</strong></p>
            <p>Anak dapat menerima komentar yang menghina, mengejek, atau merendahkan penampilan maupun pendapat mereka.</p>

            <p><strong>4. Interaksi dengan orang asing</strong></p>
            <p>Media sosial memungkinkan siapa pun mengirim pesan atau mengikuti akun anak. Tidak semua orang yang menghubungi anak memiliki niat baik.</p>

            <p><strong>5. Jejak digital</strong></p>
            <p>Unggahan yang dibuat hari ini dapat tetap tersimpan atau tersebar meskipun sudah dihapus dari akun. Karena itu, anak perlu memahami bahwa aktivitas online dapat memiliki dampak jangka panjang.</p>

            <p><strong>6. Tekanan sosial dan perbandingan diri</strong></p>
            <p>Melihat kehidupan orang lain melalui media sosial secara terus-menerus dapat membuat anak merasa kurang percaya diri atau membandingkan dirinya dengan orang lain.</p>

            <h3>Contoh Situasi yang Perlu Diwaspadai</h3>
            <p>Anak mengunggah foto menggunakan seragam sekolah dan menuliskan lokasi tempat tinggalnya. Seorang pengguna yang tidak dikenal kemudian mengirim pesan dan menanyakan kebiasaan serta lokasi anak. Jika informasi tersebut diberikan, privasi dan keamanan anak dapat terancam.</p>

            <h3>Tanda Penggunaan Media Sosial yang Perlu Diperhatikan</h3>
            <ul>
                <li>Anak sering menerima pesan dari akun yang tidak dikenal.</li>
                <li>Anak mengunggah informasi pribadi tanpa memahami risikonya.</li>
                <li>Anak merasa sedih atau cemas setelah membaca komentar.</li>
                <li>Anak terlalu sering memeriksa jumlah suka dan komentar.</li>
                <li>Anak sulit membatasi waktu penggunaan media sosial.</li>
                <li>Anak terlihat takut ketika orang tua membicarakan aktivitas online mereka.</li>
            </ul>

            <h3>Yang Dapat Dilakukan Orang Tua</h3>
            <ul>
                <li>Sesuaikan penggunaan media sosial dengan batas usia dan ketentuan platform.</li>
                <li>Atur akun menjadi privat jika fitur tersebut tersedia dan sesuai kebutuhan.</li>
                <li>Periksa siapa saja yang dapat mengikuti, mengomentari, dan mengirim pesan kepada anak.</li>
                <li>Ajarkan anak untuk tidak menerima permintaan pertemanan dari akun yang mencurigakan.</li>
                <li>Ingatkan anak untuk meminta izin sebelum mengunggah foto orang lain.</li>
                <li>Periksa pengaturan lokasi dan hindari membagikan lokasi secara langsung kepada publik.</li>
                <li>Ajarkan anak untuk tidak membalas komentar atau pesan yang mengandung ancaman dan penghinaan.</li>
            </ul>

            <h3>Memahami Jejak Digital</h3>
            <p>Jejak digital adalah rekam aktivitas yang ditinggalkan seseorang ketika menggunakan internet. Contohnya adalah foto yang diunggah, komentar yang ditulis, video yang dibagikan, serta informasi yang dimasukkan ke dalam sebuah platform.</p>

            <p>Jelaskan kepada anak bahwa sebelum mengunggah sesuatu, mereka perlu mempertimbangkan apakah informasi tersebut aman untuk dilihat orang lain. Ajarkan juga untuk tidak mengunggah sesuatu ketika sedang marah atau hanya karena mengikuti tren.</p>

            <h3>Bangun Kebiasaan Bermedia Sosial yang Sehat</h3>
            <p>Orang tua dapat membuat kesepakatan mengenai waktu penggunaan media sosial, jenis konten yang boleh diakses, dan batasan dalam berkomunikasi dengan pengguna lain.</p>

            <p>Selain itu, ajak anak melakukan kegiatan di luar internet seperti berolahraga, membaca, bermain bersama teman, atau menghabiskan waktu dengan keluarga. Keseimbangan antara aktivitas online dan offline penting untuk mendukung perkembangan anak.</p>

            <p><strong>Ingat:</strong> Media sosial dapat memberikan manfaat jika digunakan secara bijak. Peran orang tua adalah membantu anak membangun kebiasaan digital yang aman, sehat, dan bertanggung jawab.</p>',NULL);

-- ---------- SOAL KUIS ----------
INSERT INTO `soal_kuis` (`kategori`,`pertanyaan`,`pilihan_a`,`pilihan_b`,`pilihan_c`,`pilihan_d`,`jawaban_benar`,`pembahasan`) VALUES
('Game Online','Anak Anda diajak berteman oleh orang asing dalam game online. Apa yang sebaiknya dilakukan?','Membiarkan anak berbagi informasi pribadi','Mengajarkan anak untuk berhati-hati dan tidak membagikan data pribadi','Meminta anak langsung bertemu orang tersebut','Membiarkan semua percakapan tanpa pengawasan','B','Anak perlu memahami bahwa orang yang dikenal di internet belum tentu dapat dipercaya. Jangan membagikan informasi pribadi kepada orang asing.'),
('Privasi Digital','Informasi apa yang tidak boleh dibagikan anak kepada orang asing di internet?','Nama lengkap, alamat rumah, dan nomor telepon','Film kartun favorit','Warna kesukaan','Hobi bermain','A','Nama lengkap, alamat, dan nomor telepon termasuk informasi pribadi yang harus dilindungi.'),
('YouTube','Bagaimana cara mengurangi risiko anak menonton konten yang tidak sesuai usia?','Membiarkan anak menonton semua video','Menghapus seluruh aplikasi video','Mengaktifkan pembatasan konten dan mendampingi anak','Memberikan HP tanpa pengawasan','C','Orang tua dapat memanfaatkan fitur pembatasan konten dan pendampingan saat anak menonton.'),
('Cyberbullying','Anak terlihat sedih setelah menerima pesan dari teman di media sosial. Apa tindakan terbaik?','Memarahi anak','Mengabaikan perubahan perilakunya','Meminta anak menghapus semua akun','Mengajak anak bercerita dan mendengarkan tanpa menghakimi','D','Komunikasi terbuka membantu anak merasa aman untuk bercerita ketika mengalami perundungan online.'),
('Penipuan Digital','Seseorang menawarkan hadiah game gratis dengan meminta kode OTP anak. Apa yang harus dilakukan?','Memberikan kode OTP','Menolak dan tidak membagikan kode OTP','Mengirimkan kata sandi akun','Mencoba mengikuti instruksi','B','Kode OTP bersifat rahasia. Jangan pernah membagikannya kepada siapa pun.'),
('Media Sosial','Apa manfaat mengatur akun media sosial anak menjadi privat?','Semua orang dapat melihat aktivitas anak','Anak bebas menerima semua pesan','Membantu membatasi orang yang dapat melihat konten anak','Menghilangkan seluruh risiko internet','C','Pengaturan privat membantu mengontrol siapa yang dapat melihat unggahan dan informasi anak, meskipun bukan perlindungan yang sempurna.'),
('Keamanan Perangkat','Mengapa orang tua perlu menggunakan fitur kontrol orang tua?','Untuk membantu mengelola aktivitas dan penggunaan perangkat anak','Agar anak tidak bisa belajar menggunakan internet','Untuk menghapus semua aplikasi','Agar perangkat selalu terkunci','A','Kontrol orang tua membantu mengelola waktu layar, konten, dan aktivitas digital anak sesuai kebutuhan.'),
('Penipuan Digital','Anak menerima tautan hadiah game dari akun tidak dikenal. Apa yang sebaiknya dilakukan?','Langsung membuka tautan','Mengisi semua data yang diminta','Meneruskan tautan ke teman','Tidak membuka tautan dan memeriksa kebenarannya bersama orang tua','D','Tautan mencurigakan bisa digunakan untuk pencurian akun atau data. Jangan membukanya sebelum dipastikan aman.'),
('Privasi Digital','Mengapa izin aplikasi perlu diperiksa secara berkala?','Agar aplikasi menjadi lebih banyak','Untuk memastikan aplikasi hanya mengakses data yang diperlukan','Agar semua aplikasi mendapat akses kamera','Supaya aplikasi berjalan tanpa batas','B','Pemeriksaan izin aplikasi membantu mengurangi akses yang tidak diperlukan terhadap data pribadi anak.'),
('Pendampingan','Apa kebiasaan terbaik untuk membangun keamanan digital anak?','Melarang anak menggunakan internet selamanya','Memberikan HP tanpa aturan','Membangun komunikasi terbuka dan mendampingi penggunaan internet','Mengabaikan aktivitas digital anak','C','Pendampingan dan komunikasi terbuka membantu anak memahami risiko serta berani meminta bantuan ketika mengalami masalah.');

-- ---------- SOAL PENILAIAN AWAL ----------
-- Pilihan D dikosongkan (soal asli hanya 3 pilihan); skor A=10, B=5, C=0
INSERT INTO `soal_penilaian` (`pertanyaan`,`pilihan_a`,`pilihan_b`,`pilihan_c`,`pilihan_d`,`skor_a`,`skor_b`,`skor_c`,`skor_d`) VALUES
('Apakah perangkat yang digunakan anak memiliki kunci layar?','Ya, sudah menggunakan PIN, pola, atau kata sandi.','Sudah, tetapi pengaturannya belum optimal.','Belum menggunakan kunci layar.','',10,5,0,0),
('Apakah orang tua membatasi waktu penggunaan perangkat anak?','Ya, ada batas waktu yang jelas dan diterapkan.','Kadang-kadang, belum diterapkan secara konsisten.','Belum ada batasan waktu.','',10,5,0,0),
('Apakah orang tua mengetahui aplikasi dan game yang digunakan anak?','Ya, saya mengetahui dan memeriksanya secara berkala.','Mengetahui sebagian aplikasi yang digunakan.','Tidak mengetahui aplikasi dan game yang digunakan.','',10,5,0,0),
('Apakah anak sudah memahami bahwa data pribadi tidak boleh dibagikan sembarangan?','Ya, anak sudah memahami dan menerapkannya.','Sudah pernah dijelaskan, tetapi belum sepenuhnya paham.','Belum pernah dijelaskan.','',10,5,0,0),
('Apakah akun media sosial anak memiliki pengaturan privasi yang sesuai?','Ya, akun dibuat privat dan pengaturannya diperiksa.','Sudah diatur, tetapi belum diperiksa secara berkala.','Belum diatur atau belum mengetahui pengaturannya.','',10,5,0,0),
('Apakah orang tua mengetahui dengan siapa anak berinteraksi saat bermain game online?','Ya, saya mengetahui dan mengawasi interaksinya.','Sesekali memeriksa interaksinya.','Tidak pernah memeriksa interaksinya.','',10,5,0,0),
('Apakah anak mengetahui cara menghadapi pesan, tautan, atau tawaran mencurigakan?','Ya, anak tahu untuk tidak merespons dan melapor kepada orang tua.','Anak sudah pernah diberi tahu, tetapi belum yakin cara menghadapinya.','Belum pernah diberikan pemahaman.','',10,5,0,0),
('Apakah anak memahami bahwa kode OTP dan kata sandi tidak boleh diberikan kepada orang lain?','Ya, anak memahami dan tahu untuk merahasiakannya.','Sudah pernah dijelaskan, tetapi belum sepenuhnya paham.','Belum memahami hal tersebut.','',10,5,0,0),
('Apakah orang tua mendampingi anak saat mengakses internet atau menggunakan media sosial?','Ya, dilakukan secara rutin sesuai kebutuhan anak.','Kadang-kadang saja.','Anak menggunakan internet tanpa pendampingan.','',10,5,0,0),
('Apakah anak merasa nyaman bercerita kepada orang tua ketika mengalami masalah di internet?','Ya, anak terbuka dan berani bercerita.','Anak terkadang bercerita, tetapi belum terbuka sepenuhnya.','Anak belum terbiasa bercerita tentang masalah digital.','',10,5,0,0);

-- ---------- ITEM CHECKLIST ----------
INSERT INTO `item_checklist` (`id_item`,`id_kategori`,`nama_item`,`deskripsi`) VALUES
(1,1,'Mengaktifkan kunci layar perangkat','Gunakan PIN, pola, atau metode keamanan lainnya.'),
(2,1,'Mengaktifkan fitur kontrol orang tua','Gunakan fitur pengawasan seperti Google Family Link.'),
(3,1,'Membatasi waktu penggunaan perangkat','Tentukan durasi penggunaan HP sesuai usia anak.'),
(4,1,'Memeriksa aplikasi yang terpasang','Pastikan aplikasi yang digunakan sesuai usia anak.'),
(5,2,'Mengaktifkan pembatasan konten','Batasi konten yang tidak sesuai dengan usia anak.'),
(6,2,'Mengatur akun media sosial menjadi privat','Batasi siapa saja yang dapat melihat informasi anak.'),
(7,2,'Membatasi akses lokasi perangkat','Periksa izin lokasi pada aplikasi yang digunakan anak.'),
(8,2,'Memeriksa izin aplikasi','Periksa akses kamera, mikrofon, kontak, dan penyimpanan.'),
(9,3,'Menjelaskan bahaya berbagi data pribadi','Ajarkan anak untuk tidak membagikan informasi sensitif.'),
(10,3,'Mengajarkan anak mengenali penipuan online','Jangan mudah percaya pada hadiah atau tautan mencurigakan.'),
(11,3,'Mendampingi anak saat bermain game online','Kenali teman bermain dan fitur komunikasi dalam game.'),
(12,3,'Membiasakan komunikasi terbuka dengan anak','Berikan ruang bagi anak untuk bercerita tentang pengalaman online.');
