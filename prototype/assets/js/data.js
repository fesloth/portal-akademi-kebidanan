/* Data dummy prototipe AKBIS — pengganti sementara database/backend */
(function () {
  const communityServices = [
    {
      slug: 'edukasi-kesehatan-ibu-hamil',
      title: 'Edukasi Kesehatan Ibu Hamil',
      category: 'Kesehatan Ibu dan Anak',
      date: '14 November 2026',
      location: 'Balai Desa Sukamaju, Sleman',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '42 Peserta',
      cardImage: 'assets/images/ks-edukasi-ibu-hamil.png',
      image: 'assets/images/ks-detail-galeri-1.png',
      imageAlt: 'Mahasiswi dan dosen AKBIS memberikan edukasi kesehatan kepada ibu hamil di Balai Desa Sukamaju',
      excerpt: 'Kelas pendampingan gizi seimbang, senam hamil ringan, dan pengenalan tanda bahaya kehamilan bersama tim dosen kebidanan.',
      caption: 'Sesi penyuluhan kesehatan maternal bersama ibu hamil di Balai Desa Sukamaju',
      description: [
        'Program Edukasi Kesehatan Ibu Hamil merupakan agenda pengabdian masyarakat unggulan Akademi Kebidanan Bina Sehat (AKBIS) yang bertujuan meningkatkan pemahaman ibu hamil serta keluarga mengenai pentingnya perawatan kehamilan teratur (Antenatal Care) sejak trimester pertama hingga persiapan persalinan yang aman.',
        'Dalam pelaksanaannya, tim dosen kebidanan bersama mahasiswi tingkat akhir memberikan materi interaktif mengenai pemenuhan gizi seimbang untuk mencegah anemia dan kekurangan energi kronis (KEK), pemantauan gerak janin, serta pengenalan dini tanda bahaya kehamilan seperti tekanan darah tinggi, perdarahan, dan pembengkakan ekstremitas.',
        'Selain penyuluhan klasikal, peserta juga mengikuti sesi senam hamil ringan yang dipandu langsung oleh instruktur kebidanan serta pemeriksaan tekanan darah dan konsultasi personal. Antusiasme warga dan kader posyandu setempat turut memperkuat jejaring pendampingan kesehatan ibu dan anak di wilayah Desa Sukamaju.'
      ],
      focus: [
        'Edukasi jadwal pemeriksaan kehamilan (ANC) minimal 6 kali',
        'Penyusunan menu gizi seimbang dan kepatuhan konsumsi tablet tambah darah',
        'Latihan pernapasan dan senam hamil ringan untuk kenyamanan ibu',
        'Pelibatan suami dan kader posyandu dalam kesiapsiagaan persalinan'
      ],
      gallery: [
        { image: 'assets/images/ks-detail-galeri-2.png', caption: 'Sesi senam hamil ringan dan latihan pernapasan' },
        { image: 'assets/images/ks-detail-galeri-3.png', caption: 'Konseling gizi maternal dan pemenuhan zat besi' },
        { image: 'assets/images/ks-edukasi-ibu-hamil.png', caption: 'Pemeriksaan tekanan darah dan pencatatan buku KIA' }
      ]
    },
    {
      slug: 'pelayanan-posyandu-balita',
      title: 'Pelayanan Posyandu Balita',
      category: 'Pelayanan Kesehatan',
      date: '22 November 2026',
      location: 'Posyandu Melati III, Bantul',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '65 Balita',
      cardImage: 'assets/images/ks-posyandu-balita.png',
      image: 'assets/images/ks-posyandu-balita.png',
      imageAlt: 'Pelayanan Posyandu Balita oleh mahasiswi kebidanan AKBIS',
      excerpt: 'Pemantauan berat dan tinggi badan balita, pencatatan KMS, serta konseling pencegahan stunting bagi orang tua.',
      caption: 'Penimbangan dan pemantauan tumbuh kembang balita di Posyandu Melati III',
      description: [
        'Kegiatan Pelayanan Posyandu Balita dilaksanakan bersama kader posyandu dan puskesmas setempat untuk memantau pertumbuhan serta perkembangan anak usia bawah lima tahun secara rutin.',
        'Mahasiswi AKBIS membantu proses penimbangan berat badan, pengukuran tinggi badan dan lingkar kepala, pencatatan Kartu Menuju Sehat (KMS), serta memberikan konseling gizi kepada orang tua mengenai pencegahan stunting.',
        'Kegiatan ini juga mencakup penyuluhan imunisasi dasar lengkap dan stimulasi perkembangan anak sesuai kelompok usia sebagai bentuk dukungan terhadap tumbuh kembang optimal.'
      ],
      focus: [
        'Penimbangan dan pengukuran status gizi balita',
        'Pencatatan KMS dan pelaporan hasil ke puskesmas',
        'Konseling pencegahan stunting bagi orang tua',
        'Edukasi imunisasi dasar lengkap'
      ],
      gallery: [
        { image: 'assets/images/ks-posyandu-balita.png', caption: 'Penimbangan berat badan balita' },
        { image: 'assets/images/ks-pemeriksaan-gratis.png', caption: 'Pemeriksaan kesehatan oleh tenaga kesehatan' },
        { image: 'assets/images/ks-penyuluhan-gizi.png', caption: 'Konseling gizi untuk orang tua' }
      ]
    },
    {
      slug: 'sosialisasi-asi-eksklusif',
      title: 'Sosialisasi ASI Eksklusif',
      category: 'Edukasi Kesehatan',
      date: '05 Desember 2026',
      location: 'Puskesmas Pembantu Condongcatur',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '38 Ibu Menyusui',
      cardImage: 'assets/images/ks-asi-eksklusif.png',
      image: 'assets/images/ks-asi-eksklusif.png',
      imageAlt: 'Sosialisasi ASI Eksklusif kepada ibu menyusui',
      excerpt: 'Edukasi teknik menyusui yang benar, manajemen ASI perah bagi ibu bekerja, dan dukungan konselor laktasi kampus.',
      caption: 'Edukasi teknik menyusui dan dukungan konselor laktasi kampus',
      description: [
        'Sosialisasi ASI Eksklusif ditujukan bagi ibu menyusui dan ibu hamil trimester akhir untuk memperkuat pemberian ASI eksklusif selama enam bulan pertama kehidupan.',
        'Materi meliputi teknik perlekatan dan posisi menyusui yang benar, tanda kecukupan ASI, manajemen ASI perah bagi ibu bekerja, serta cara penyimpanan ASI yang aman.',
        'Kegiatan ini mendapat dukungan konselor laktasi kampus dan bidan puskesmas sehingga peserta dapat berkonsultasi langsung mengenai kendala menyusui yang dihadapi.'
      ],
      focus: [
        'Teknik perlekatan dan posisi menyusui yang benar',
        'Tanda kecukupan ASI pada bayi',
        'Manajemen dan penyimpanan ASI perah bagi ibu bekerja',
        'Konsultasi kendala menyusui bersama konselor laktasi'
      ],
      gallery: [
        { image: 'assets/images/ks-asi-eksklusif.png', caption: 'Penyuluhan ASI eksklusif bersama ibu menyusui' },
        { image: 'assets/images/ks-edukasi-ibu-hamil.png', caption: 'Diskusi kelompok peserta sosialisasi' },
        { image: 'assets/images/ks-posyandu-balita.png', caption: 'Pemeriksaan balita dan pemantauan tumbuh kembang' }
      ]
    },
    {
      slug: 'pemeriksaan-kesehatan-gratis',
      title: 'Pemeriksaan Kesehatan Gratis',
      category: 'Pelayanan Kesehatan',
      date: '12 Desember 2026',
      location: 'Halaman Kampus AKBIS Bina Sehat',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '120 Warga',
      cardImage: 'assets/images/ks-pemeriksaan-gratis.png',
      image: 'assets/images/ks-pemeriksaan-gratis.png',
      imageAlt: 'Pemeriksaan Kesehatan Gratis bagi warga sekitar kampus AKBIS',
      excerpt: 'Pemeriksaan tekanan darah, kadar hemoglobin, gula darah sewaktu, dan konsultasi kesehatan reproduksi bagi warga sekitar.',
      caption: 'Pemeriksaan kesehatan gratis bagi warga sekitar kampus',
      description: [
        'Program Pemeriksaan Kesehatan Gratis merupakan bentuk pelayanan langsung AKBIS kepada masyarakat sekitar kampus dalam rangka meningkatkan kesadaran akan pentingnya pemeriksaan kesehatan berkala.',
        'Warga dapat memeriksakan tekanan darah, kadar hemoglobin, gula darah sewaktu, indeks massa tubuh, serta memperoleh konsultasi kesehatan reproduksi dan kesehatan ibu dan anak.',
        'Kegiatan ini melibatkan dosen, mahasiswi tingkat akhir, dan tenaga kesehatan mitra yang juga memberikan rujukan bagi warga yang memerlukan tindak lanjut di fasilitas kesehatan.'
      ],
      focus: [
        'Pemeriksaan tekanan darah dan indeks massa tubuh',
        'Pemeriksaan kadar hemoglobin dan gula darah sewaktu',
        'Konsultasi kesehatan reproduksi dan kesehatan keluarga',
        'Rujukan tindak lanjut ke fasilitas kesehatan mitra'
      ],
      gallery: [
        { image: 'assets/images/ks-pemeriksaan-gratis.png', caption: 'Pemeriksaan kesehatan gratis di halaman kampus' },
        { image: 'assets/images/ks-posyandu-balita.png', caption: 'Pemeriksaan balita dan ibu' },
        { image: 'assets/images/ks-detail-galeri-3.png', caption: 'Konsultasi dan pencatatan hasil pemeriksaan' }
      ]
    },
    {
      slug: 'penyuluhan-gizi-ibu-dan-anak',
      title: 'Penyuluhan Gizi Ibu dan Anak',
      category: 'Penyuluhan Masyarakat',
      date: '19 Desember 2026',
      location: 'Balai Kelurahan Sinduadi, Sleman',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '54 Keluarga',
      cardImage: 'assets/images/ks-penyuluhan-gizi.png',
      image: 'assets/images/ks-penyuluhan-gizi.png',
      imageAlt: 'Penyuluhan Gizi Ibu dan Anak oleh mahasiswi AKBIS',
      excerpt: 'Praktik penyusunan menu MP-ASI bergizi seimbang berbasis pangan lokal serta edukasi pemenuhan zat besi ibu menyusui.',
      caption: 'Praktik penyusunan menu MP-ASI bergizi seimbang berbasis pangan lokal',
      description: [
        'Penyuluhan Gizi Ibu dan Anak menyasar keluarga dengan anak usia 6–24 bulan untuk mendukung pemenuhan gizi seimbang pada masa pertumbuhan emas.',
        'Peserta mempraktikkan penyusunan menu Makanan Pendamping ASI (MP-ASI) berbasis pangan lokal yang terjangkau namun tetap bergizi seimbang.',
        'Edukasi juga mencakup pemenuhan zat besi bagi ibu menyusui, pencegahan anemia, dan pola asuh makan yang responsif bagi anak.'
      ],
      focus: [
        'Praktik penyusunan menu MP-ASI berbasis pangan lokal',
        'Edukasi pemenuhan zat besi dan pencegahan anemia',
        'Pola asuh makan yang responsif pada anak',
        'Konseling gizi keluarga secara personal'
      ],
      gallery: [
        { image: 'assets/images/ks-penyuluhan-gizi.png', caption: 'Praktik penyusunan menu MP-ASI' },
        { image: 'assets/images/ks-edukasi-ibu-hamil.png', caption: 'Diskusi gizi ibu dan anak bersama peserta' },
        { image: 'assets/images/ks-posyandu-balita.png', caption: 'Pemantauan tumbuh kembang anak' }
      ]
    },
    {
      slug: 'edukasi-kesehatan-remaja',
      title: 'Edukasi Kesehatan Remaja',
      category: 'Edukasi Kesehatan',
      date: '26 Desember 2026',
      location: 'SMA Negeri 1 Mlati, Sleman',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Selesai',
      participants: '96 Siswi',
      cardImage: 'assets/images/ks-edukasi-remaja.png',
      image: 'assets/images/ks-edukasi-remaja.png',
      imageAlt: 'Edukasi Kesehatan Remaja oleh dosen dan mahasiswi AKBIS',
      excerpt: 'Sosialisasi pencegahan anemia pada remaja putri, kebersihan menstruasi, dan pemahaman kesehatan reproduksi sejak dini.',
      caption: 'Sosialisasi kesehatan reproduksi dan pencegahan anemia pada remaja putri',
      description: [
        'Edukasi Kesehatan Remaja merupakan kegiatan penyuluhan di sekolah mitra untuk membekali remaja putri dengan pengetahuan kesehatan reproduksi yang benar.',
        'Materi mencakup pencegahan anemia pada remaja putri, personal hygiene saat menstruasi, serta pemahaman perubahan fisik dan psikis pada masa pubertas.',
        'Sesi interaktif dengan kuis dan diskusi kelompok membuat peserta lebih mudah memahami dan berani bertanya mengenai kesehatan reproduksi.'
      ],
      focus: [
        'Pencegahan anemia pada remaja putri',
        'Kebersihan diri dan manajemen menstruasi',
        'Pemahaman kesehatan reproduksi pada masa pubertas',
        'Diskusi interaktif dan tanya jawab bersama mahasiswi AKBIS'
      ],
      gallery: [
        { image: 'assets/images/ks-edukasi-remaja.png', caption: 'Penyuluhan kesehatan remaja di SMA Negeri 1 Mlati' },
        { image: 'assets/images/ks-penyuluhan-gizi.png', caption: 'Edukasi gizi seimbang untuk remaja' },
        { image: 'assets/images/ks-edukasi-ibu-hamil.png', caption: 'Sesi diskusi interaktif bersama peserta' }
      ]
    }
  ];

  const news = [
    {
      slug: 'wisuda-angkat-sumpah-profesi-84-bidan-baru',
      title: 'Wisuda & Angkat Sumpah Profesi 84 Bidan Baru',
      date: '18 Desember 2026',
      category: 'Kampus',
      image: 'assets/images/berita-wisuda.png',
      imageAlt: 'Wisuda dan Angkat Sumpah Lulusan AKBIS',
      excerpt: 'Lulusan angkatan XXII resmi menyandang gelar Ahli Madya Kebidanan dan siap bertugas di fasilitas kesehatan daerah.',
      content: [
        'Sebanyak 84 lulusan angkatan XXII Akademi Kebidanan Bina Sehat (AKBIS) resmi menyandang gelar Ahli Madya Kebidanan (A.Md.Keb) dalam prosesi wisuda dan angkat sumpah profesi yang berlangsung di kampus AKBIS.',
        'Prosesi angkat sumpah dipimpin langsung oleh Direktur AKBIS, Dr. Hj. Siti Rahmawati, S.Si.T., M.Kes., disaksikan oleh perwakilan Dinas Kesehatan, mitra rumah sakit, serta orang tua wisudawan.',
        'Para lulusan telah menyelesaikan seluruh kompetensi klinik dan uji kompetensi profesi serta siap ditempatkan di berbagai fasilitas kesehatan, mulai dari puskesmas hingga rumah sakit daerah.'
      ]
    },
    {
      slug: 'seminar-nasional-asuhan-kebidanan-berkelanjutan',
      title: 'Seminar Nasional Asuhan Kebidanan Berkelanjutan',
      date: '09 Desember 2026',
      category: 'Akademik',
      image: 'assets/images/berita-seminar.png',
      imageAlt: 'Seminar Ilmiah Kesehatan Ibu dan Neonatal AKBIS',
      excerpt: 'Menghadirkan pakar kesehatan maternal untuk membahas pendampingan kehamilan berisiko di layanan primer.',
      content: [
        'AKBIS menyelenggarakan Seminar Nasional bertema Asuhan Kebidanan Berkelanjutan yang dihadiri dosen, mahasiswi, bidan praktisi, dan mahasiswa dari berbagai institusi.',
        'Seminar menghadirkan pakar kesehatan maternal untuk membahas pendampingan kehamilan berisiko di layanan primer serta pentingnya kontinuitas asuhan sejak masa kehamilan hingga nifas.',
        'Peserta memperoleh wawasan terbaru berbasis bukti ilmiah yang dapat diterapkan dalam praktik kebidanan sehari-hari.'
      ]
    },
    {
      slug: 'perluasan-mitra-lahan-praktik-klinik-rsud',
      title: 'Perluasan Mitra Lahan Praktik Klinik di RSUD',
      date: '28 November 2026',
      category: 'Kerja Sama',
      image: 'assets/images/berita-kerjasama.png',
      imageAlt: 'Penandatanganan Kerjasama Lahan Praktik Rumah Sakit',
      excerpt: 'AKBIS menandatangani nota kesepahaman dengan tiga rumah sakit rujukan untuk memperkuat pengalaman klinis mahasiswi.',
      content: [
        'AKBIS menandatangani nota kesepahaman kerja sama dengan tiga rumah sakit rujukan terkait penyediaan lahan praktik klinik bagi mahasiswi Program Studi D3 Kebidanan.',
        'Kerja sama ini meliputi bimbingan praktik di ruang bersalin, ruang nifas, poli kebidanan, dan ruang perawatan bayi baru lahir.',
        'Diharapkan kemitraan ini semakin memperkuat pengalaman klinis mahasiswi sebelum terjun langsung melayani masyarakat.'
      ]
    },
    {
      slug: 'pembukaan-penerimaan-mahasiswa-baru-gelombang-ii',
      title: 'Pembukaan Penerimaan Mahasiswa Baru Gelombang II',
      date: '21 Desember 2026',
      category: 'Kampus',
      image: 'assets/images/hero-campus.png',
      imageAlt: 'Mahasiswi Akademi Kebidanan Bina Sehat di lingkungan kampus',
      excerpt: 'Pendaftaran mahasiswa baru Gelombang II tahun akademik 2027/2028 dibuka hingga akhir Februari 2027.',
      content: [
        'AKBIS membuka pendaftaran Penerimaan Mahasiswa Baru Gelombang II untuk tahun akademik 2027/2028 dengan kuota terbatas.',
        'Calon mahasiswa dapat mendaftar secara daring melalui halaman pendaftaran atau datang langsung ke kampus. Seleksi meliputi pemeriksaan berkas dan tes potensi akademik.',
        'Tersedia beasiswa prestasi dan beasiswa yayasan bagi calon mahasiswa berprestasi dengan kuota terbatas.'
      ]
    },
    {
      slug: 'mahasiswi-raih-juara-lomba-karya-ilmiah-kebidanan',
      title: 'Mahasiswi Raih Juara Lomba Karya Ilmiah Kebidanan',
      date: '02 Desember 2026',
      category: 'Prestasi',
      image: 'assets/images/prodi-praktik.png',
      imageAlt: 'Mahasiswi AKBIS mengikuti pembelajaran praktik kebidanan',
      excerpt: 'Tim mahasiswi AKBIS meraih juara pertama lomba karya tulis ilmiah tingkat regional dengan penelitian tentang anemia pada ibu hamil.',
      content: [
        'Tim mahasiswi AKBIS berhasil meraih juara pertama pada lomba karya tulis ilmiah kebidanan tingkat regional yang diikuti oleh berbagai institusi pendidikan kebidanan.',
        'Karya ilmiah yang diangkat berfokus pada upaya pencegahan anemia pada ibu hamil melalui edukasi gizi berbasis pangan lokal.',
        'Pencapaian ini menjadi bukti dukungan AKBIS terhadap budaya penelitian dan inovasi di kalangan mahasiswi.'
      ]
    },
    {
      slug: 'pelatihan-kader-posyandu-pencatatan-digital',
      title: 'Pelatihan Kader Posyandu untuk Pencatatan Digital',
      date: '12 November 2026',
      category: 'Pengabdian',
      image: 'assets/images/ks-posyandu-balita.png',
      imageAlt: 'Pelayanan Posyandu Balita oleh mahasiswi AKBIS',
      excerpt: 'Kader posyandu binaan AKBIS dilatih menggunakan aplikasi pencatatan tumbuh kembang balita secara digital.',
      content: [
        'AKBIS bersama puskesmas mitra menggelar pelatihan pencatatan digital bagi kader posyandu di wilayah binaan.',
        'Kader dilatih memasukkan data penimbangan balita, memantau status gizi, dan membuat laporan bulanan secara lebih cepat dan akurat.',
        'Kegiatan ini merupakan bagian dari program pengabdian masyarakat yang berkelanjutan di bidang kesehatan ibu dan anak.'
      ]
    }
  ];

  const announcements = [
    {
      id: 'pengumuman-1',
      date: '21 Desember 2026',
      category: 'Pendaftaran',
      title: 'Penerimaan Mahasiswa Baru Gelombang II TA 2027/2028',
      pinned: true,
      excerpt: 'Pendaftaran Gelombang II dibuka mulai 5 Januari hingga 28 Februari 2027. Seleksi meliputi pemeriksaan berkas dan tes potensi akademik.',
      content: 'Calon mahasiswa dapat mendaftar secara daring atau datang langsung ke kampus AKBIS. Berkas yang diperlukan meliputi ijazah SMA/SMK sederajat, rapor, fotokopi KTP, dan pas foto terbaru. Informasi lebih lanjut dapat menghubungi bagian akademik.'
    },
    {
      id: 'pengumuman-2',
      date: '15 Desember 2026',
      category: 'Akademik',
      title: 'Jadwal Pembekalan Praktik Klinik Kebidanan Semester V',
      pinned: false,
      excerpt: 'Pembekalan praktik klinik dilaksanakan pada 6–8 Januari 2027 di Aula Kampus AKBIS.',
      content: 'Seluruh mahasiswi Semester V wajib mengikuti pembekalan praktik klinik sebelum ditempatkan di lahan praktik mitra. Peserta diharapkan membawa buku panduan praktik dan mengenakan seragam praktik.'
    },
    {
      id: 'pengumuman-3',
      date: '04 Desember 2026',
      category: 'Kemahasiswaan',
      title: 'Pengumuman Penerima Beasiswa Yayasan Bina Sehat',
      pinned: false,
      excerpt: 'Daftar penerima beasiswa Yayasan Bina Sehat semester genap telah diumumkan melalui papan informasi kampus.',
      content: 'Penerima beasiswa diharapkan melakukan verifikasi berkas di bagian kemahasiswaan paling lambat 12 Desember 2026. Keputusan penerima beasiswa bersifat final.'
    },
    {
      id: 'pengumuman-4',
      date: '25 November 2026',
      category: 'Akademik',
      title: 'Kalender Akademik & Batas Pengisian KRS Semester Genap',
      pinned: false,
      excerpt: 'Pengisian KRS semester genap dibuka 5–16 Januari 2027 melalui dosen pembimbing akademik.',
      content: 'Mahasiswi diimbau memperhatikan batas waktu pengisian KRS dan berkonsultasi dengan dosen pembimbing akademik sebelum memilih mata kuliah. Keterlambatan pengisian KRS dapat memengaruhi status registrasi semester.'
    },
    {
      id: 'pengumuman-5',
      date: '10 Desember 2026',
      category: 'Akademik',
      title: 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
      pinned: false,
      excerpt: 'Ujian Akhir Semester Ganjil dilaksanakan pada 11–22 Januari 2027 sesuai jadwal masing-masing mata kuliah.',
      content: 'Kartu ujian dapat diambil di bagian akademik mulai 5 Januari 2027. Mahasiswi wajib menyelesaikan administrasi keuangan sebelum mengikuti ujian.'
    },
    {
      id: 'pengumuman-6',
      date: '01 Desember 2026',
      category: 'Kemahasiswaan',
      title: 'Pendaftaran Relawan Kegiatan Pengabdian Masyarakat Semester Genap',
      pinned: false,
      excerpt: 'AKBIS membuka pendaftaran relawan pengabdian masyarakat untuk enam kegiatan pada semester genap 2026/2027.',
      content: 'Mahasiswi yang berminat dapat mendaftar melalui ketua kelas masing-masing. Relawan terpilih akan mengikuti orientasi kegiatan sebelum pelaksanaan di lapangan.'
    }
  ];

  window.AKBIS_DATA = {
    communityServices: communityServices,
    news: news,
    announcements: announcements
  };
})();
