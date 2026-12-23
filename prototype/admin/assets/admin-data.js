/* Data dummy prototipe admin AKBIS (simulasi frontend, belum terhubung database) */
window.AKBIS_ADMIN = {
  user: {
    name: 'Administrator',
    email: 'admin@akbisbinasehat.ac.id',
    initials: 'AD',
    role: 'Administrator'
  },

  /* Statistik ringkas dashboard */
  stats: {
    news: 12,
    announcements: 8,
    programs: 1,
    facilities: 4,
    services: 6,
    servicesPublished: 4,
    servicesDraft: 2
  },

  /* Kegiatan pengabdian masyarakat */
  services: [
    {
      id: 'ks-1',
      slug: 'edukasi-kesehatan-ibu-hamil',
      title: 'Edukasi Kesehatan Ibu Hamil',
      category: 'Edukasi Kesehatan',
      date: '14 Nov 2026',
      dateISO: '2026-11-14',
      location: 'Balai Desa Banyuraden, Sleman',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Dipublikasikan',
      participants: '42 Peserta',
      image: '../assets/images/ks-edukasi-ibu-hamil.png',
      description: 'Kegiatan edukasi kesehatan ibu hamil yang menyasar ibu hamil di Desa Banyuraden, Sleman. Materi mencakup gizi seimbang selama kehamilan, senam hamil ringan, serta pengenalan tanda bahaya kehamilan yang perlu segera ditangani di fasilitas kesehatan.'
    },
    {
      id: 'ks-2',
      slug: 'pelayanan-posyandu-balita',
      title: 'Pelayanan Posyandu Balita',
      category: 'Pelayanan Kesehatan',
      date: '22 Nov 2026',
      dateISO: '2026-11-22',
      location: 'Posyandu Melati III, Bantul',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Dipublikasikan',
      participants: '65 Balita',
      image: '../assets/images/ks-posyandu-balita.png',
      description: 'Pelayanan posyandu balita berupa pemantauan berat dan tinggi badan, pencatatan Kartu Menuju Sehat (KMS), serta konseling pencegahan stunting bagi orang tua di wilayah Posyandu Melati III, Bantul.'
    },
    {
      id: 'ks-3',
      slug: 'sosialisasi-asi-eksklusif',
      title: 'Sosialisasi ASI Eksklusif',
      category: 'Edukasi Kesehatan',
      date: '05 Des 2026',
      dateISO: '2026-12-05',
      location: 'Puskesmas Pembantu Condongcatur',
      organizer: 'LPM & HIMA Kebidanan AKBIS',
      status: 'Dipublikasikan',
      participants: '38 Ibu Menyusui',
      image: '../assets/images/ks-asi-eksklusif.png',
      description: 'Edukasi menyusui berupa teknik perlekatan dan posisi menyusui yang benar, manajemen ASI perah bagi ibu bekerja, serta pendampingan konselor laktasi kampus bagi ibu menyusui.'
    },
    {
      id: 'ks-4',
      slug: 'pemeriksaan-kesehatan-gratis',
      title: 'Pemeriksaan Kesehatan Gratis',
      category: 'Pelayanan Kesehatan',
      date: '12 Des 2026',
      dateISO: '2026-12-12',
      location: 'Halaman Kampus AKBIS, Yogyakarta',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Dipublikasikan',
      participants: '120 Warga',
      image: '../assets/images/ks-pemeriksaan-gratis.png',
      description: 'Pemeriksaan kesehatan gratis bagi warga sekitar kampus yang meliputi pemeriksaan tekanan darah, kadar hemoglobin, gula darah sewaktu, serta konsultasi kesehatan reproduksi.'
    },
    {
      id: 'ks-5',
      slug: 'penyuluhan-gizi-ibu-dan-anak',
      title: 'Penyuluhan Gizi Ibu dan Anak',
      category: 'Kesehatan Ibu dan Anak',
      date: '19 Des 2026',
      dateISO: '2026-12-19',
      location: 'Kelurahan Tirtonirmolo, Bantul',
      organizer: 'Prodi D3 Kebidanan AKBIS Bina Sehat',
      status: 'Draft',
      participants: '54 Keluarga',
      image: '../assets/images/ks-penyuluhan-gizi.png',
      description: 'Praktik penyusunan menu MP-ASI bergizi seimbang berbasis pangan lokal, dilanjutkan edukasi pemenuhan zat besi bagi ibu menyusui di Kelurahan Tirtonirmolo, Bantul.'
    },
    {
      id: 'ks-6',
      slug: 'edukasi-kesehatan-remaja',
      title: 'Edukasi Kesehatan Remaja',
      category: 'Penyuluhan Masyarakat',
      date: '26 Des 2026',
      dateISO: '2026-12-26',
      location: 'SMA Negeri 1 Gamping, Sleman',
      organizer: 'BEM & HIMA Kebidanan AKBIS',
      status: 'Draft',
      participants: '96 Siswi',
      image: '../assets/images/ks-edukasi-remaja.png',
      description: 'Sosialisasi pencegahan anemia pada remaja putri, kebersihan menstruasi, dan pemahaman kesehatan reproduksi sejak dini bagi siswi SMA Negeri 1 Gamping, Sleman.'
    }
  ],

  /* Berita kampus */
  news: [
    {
      id: 'news-1',
      slug: 'wisuda-angkat-sumpah-profesi-84-bidan-baru',
      title: 'Wisuda & Angkat Sumpah Profesi 84 Bidan Baru',
      category: 'Akademik',
      date: '18 Des 2026',
      dateISO: '2026-12-18',
      status: 'Terbit',
      image: '../assets/images/berita-wisuda.png',
      excerpt: 'Lulusan angkatan XXII resmi menyandang gelar Ahli Madya Kebidanan dan siap bertugas di fasilitas kesehatan daerah.'
    },
    {
      id: 'news-2',
      slug: 'seminar-nasional-asuhan-kebidanan-berkelanjutan',
      title: 'Seminar Nasional Asuhan Kebidanan Berkelanjutan',
      category: 'Akademik',
      date: '09 Des 2026',
      dateISO: '2026-12-09',
      status: 'Terbit',
      image: '../assets/images/berita-seminar.png',
      excerpt: 'Menghadirkan pakar kesehatan maternal untuk membahas pendampingan kehamilan berisiko di layanan primer.'
    },
    {
      id: 'news-3',
      slug: 'perluasan-mitra-lahan-praktik-klinik-rsud',
      title: 'Perluasan Mitra Lahan Praktik Klinik di RSUD',
      category: 'Kerja Sama',
      date: '28 Nov 2026',
      dateISO: '2026-11-28',
      status: 'Terbit',
      image: '../assets/images/berita-kerjasama.png',
      excerpt: 'AKBIS menandatangani nota kesepahaman dengan tiga rumah sakit rujukan untuk memperkuat pengalaman klinis mahasiswi.'
    },
    {
      id: 'news-4',
      slug: 'mahasiswi-akbis-raih-juara-lomba-asuhan-kebidanan',
      title: 'Mahasiswi AKBIS Raih Juara Lomba Asuhan Kebidanan',
      category: 'Prestasi',
      date: '20 Nov 2026',
      dateISO: '2026-11-20',
      status: 'Terbit',
      image: '../assets/images/prodi-praktik.png',
      excerpt: 'Tim mahasiswi semester V berhasil meraih juara pertama lomba simulasi asuhan persalinan tingkat provinsi.'
    },
    {
      id: 'news-5',
      slug: 'workshop-penulisan-karya-tulis-ilmiah',
      title: 'Workshop Penulisan Karya Tulis Ilmiah Mahasiswi',
      category: 'Kemahasiswaan',
      date: '12 Nov 2026',
      dateISO: '2026-11-12',
      status: 'Draft',
      image: '../assets/images/fasilitas-ruang-kuliah.png',
      excerpt: 'Pendampingan penyusunan proposal penelitian kebidanan bagi mahasiswi semester akhir.'
    },
    {
      id: 'news-6',
      slug: 'bakti-sosial-kesehatan-reproduksi-remaja',
      title: 'Bakti Sosial Kesehatan Reproduksi Remaja',
      category: 'Kemahasiswaan',
      date: '05 Nov 2026',
      dateISO: '2026-11-05',
      status: 'Draft',
      image: '../assets/images/ks-edukasi-remaja.png',
      excerpt: 'Kegiatan bakti sosial mahasiswi AKBIS bersama puskesmas setempat untuk remaja di wilayah Sleman.'
    }
  ],

  /* Pengumuman */
  announcements: [
    {
      id: 'ann-1',
      title: 'Penerimaan Mahasiswa Baru Gelombang II TA 2027/2028',
      category: 'Akademik',
      date: '21 Des 2026',
      dateISO: '2026-12-21',
      status: 'Aktif',
      priority: true,
      image: '../assets/images/hero-campus.png',
      excerpt: 'Pendaftaran gelombang II dibuka hingga 31 Januari 2027 melalui panitia penerimaan mahasiswa baru AKBIS.'
    },
    {
      id: 'ann-2',
      title: 'Jadwal Pembekalan Praktik Klinik Kebidanan Semester V',
      category: 'Akademik',
      date: '15 Des 2026',
      dateISO: '2026-12-15',
      status: 'Aktif',
      priority: false,
      image: '../assets/images/prodi-praktik.png',
      excerpt: 'Pembekalan praktik klinik dilaksanakan pada 5–7 Januari 2027 di ruang kuliah utama AKBIS.'
    },
    {
      id: 'ann-3',
      title: 'Pengumuman Penerima Beasiswa Yayasan Bina Sehat',
      category: 'Beasiswa',
      date: '04 Des 2026',
      dateISO: '2026-12-04',
      status: 'Aktif',
      priority: false,
      image: '../assets/images/fasilitas-ruang-kuliah.png',
      excerpt: 'Daftar penerima beasiswa yayasan semester genap telah diumumkan oleh bagian kemahasiswaan.'
    },
    {
      id: 'ann-4',
      title: 'Kalender Akademik & Batas Pengisian KRS Semester Genap',
      category: 'Akademik',
      date: '25 Nov 2026',
      dateISO: '2026-11-25',
      status: 'Aktif',
      priority: false,
      image: '../assets/images/fasilitas-perpustakaan.png',
      excerpt: 'Pengisian KRS semester genap dibuka hingga 9 Januari 2027 melalui dosen pembimbing akademik.'
    },
    {
      id: 'ann-5',
      title: 'Pendaftaran UKM dan Organisasi Mahasiswa Semester Genap',
      category: 'Kemahasiswaan',
      date: '18 Nov 2026',
      dateISO: '2026-11-18',
      status: 'Draft',
      priority: false,
      image: '../assets/images/hero-campus.png',
      excerpt: 'Seluruh mahasiswi dapat mendaftar kegiatan UKM dan organisasi mahasiswa AKBIS.'
    },
    {
      id: 'ann-6',
      title: 'Libur Nasional dan Cuti Bersama Hari Raya',
      category: 'Umum',
      date: '10 Nov 2026',
      dateISO: '2026-11-10',
      status: 'Draft',
      priority: false,
      image: '../assets/images/hero-campus.png',
      excerpt: 'Kegiatan akademik dan administrasi diliburkan mengikuti kalender libur nasional.'
    }
  ],

  /* Program studi */
  programs: [
    {
      id: 'prodi-1',
      name: 'D3 Kebidanan',
      level: 'Diploma III',
      degree: 'A.Md.Keb',
      duration: '3 Tahun (6 Semester)',
      accreditation: 'Baik Sekali',
      description: 'Program Diploma III Kebidanan dirancang selama 6 semester dengan proporsi 60% praktik klinik dan laboratorium serta 40% pendalaman teori bersama dosen praktisi dan bidan senior.'
    }
  ],

  /* Fasilitas kampus */
  facilities: [
    {
      id: 'fas-1',
      name: 'Laboratorium Kebidanan',
      category: 'Laboratorium',
      description: 'Dilengkapi manekin anatomi persalinan, instrumen ANC/PNC, dan peralatan pemeriksaan kehamilan modern.',
      image: '../assets/images/fasilitas-lab.png'
    },
    {
      id: 'fas-2',
      name: 'Perpustakaan',
      category: 'Perpustakaan',
      description: 'Koleksi buku teks kesehatan, jurnal ilmiah kebidanan terakreditasi, serta ruang baca yang nyaman dan kondusif.',
      image: '../assets/images/fasilitas-perpustakaan.png'
    },
    {
      id: 'fas-3',
      name: 'Ruang Praktik',
      category: 'Ruang Praktik',
      description: 'Simulasi ruang bersalin dan perawatan bayi baru lahir yang menyerupai kondisi pelayanan klinik sesungguhnya.',
      image: '../assets/images/fasilitas-ruang-praktik.png'
    },
    {
      id: 'fas-4',
      name: 'Ruang Kuliah',
      category: 'Ruang Kuliah',
      description: 'Ruang kelas ergonomis berpendingin udara dengan perangkat presentasi interaktif dan pencahayaan alami.',
      image: '../assets/images/fasilitas-ruang-kuliah.png'
    }
  ],

  /* Profil institusi */
  profile: {
    name: 'Akademi Kebidanan Bina Sehat',
    shortName: 'AKBIS Bina Sehat',
    tagline: 'Mewujudkan Bidan Profesional, Peduli, dan Berintegritas.',
    founded: '2004',
    accreditation: 'Baik Sekali (LAM-PTKes)',
    address: 'Jl. Kesehatan No. 48, Sinduadi, Mlati, Sleman, DI Yogyakarta 55284',
    phone: '(0274) 552-819',
    email: 'info@akbisbinasehat.ac.id',
    operationalHours: 'Senin–Jumat, 08.00–16.00 WIB',
    website: 'https://akbisbinasehat.ac.id',
    history: 'Akademi Kebidanan Bina Sehat (AKBIS) hadir sebagai jawaban atas kebutuhan tenaga kebidanan yang kompeten dan berakhlak mulia di Indonesia. Sejak berdiri pada tahun 2004, AKBIS tumbuh menjadi institusi pendidikan vokasi yang memadukan penguasaan ilmu kebidanan berbasis bukti dengan nilai kepedulian terhadap kesehatan ibu dan anak.'
  },

  /* Sambutan direktur */
  greeting: {
    name: 'Dr. Hj. Siti Rahmawati, S.Si.T., M.Kes.',
    position: 'Direktur Akademi Kebidanan Bina Sehat',
    title: 'Mendidik dengan Hati, Mengabdi dengan Ilmu',
    image: '../assets/images/direktur.png',
    body: 'Selamat datang di Akademi Kebidanan Bina Sehat (AKBIS). Sejak berdiri, kami berkomitmen menyelenggarakan pendidikan vokasi kebidanan yang berpusat pada kemanusiaan, ketelitian klinis, dan pengabdian nyata bagi kesehatan ibu dan anak di Indonesia.\n\nMelalui pembelajaran berbasis praktik klinik serta pendampingan langsung di tengah masyarakat, setiap lulusan kami dibekali kepekaan sosial dan integritas profesi untuk menjawab tantangan kesehatan keluarga masa kini.'
  },

  /* Visi, misi, dan nilai institusi */
  visionMission: {
    vision: 'Menjadi institusi pendidikan vokasi kebidanan yang unggul, humanis, dan terpercaya dalam menghasilkan bidan profesional yang berintegritas serta berdaya saing di tingkat nasional pada tahun 2030.',
    missions: [
      'Menyelenggarakan pendidikan D3 Kebidanan yang adaptif terhadap perkembangan ilmu kesehatan maternal dan neonatal.',
      'Mengembangkan penelitian terapan di bidang kesehatan ibu, bayi, dan keluarga berbasis kebutuhan masyarakat lokal.',
      'Melaksanakan pengabdian kepada masyarakat secara berkelanjutan untuk meningkatkan derajat kesehatan keluarga.',
      'Menjalin kemitraan strategis dengan rumah sakit, puskesmas, dan organisasi profesi kebidanan.'
    ],
    values: [
      { title: 'Profesional', description: 'Menguasai kompetensi kebidanan berbasis bukti ilmiah dan standar pelayanan kesehatan maternal serta neonatal.' },
      { title: 'Peduli', description: 'Berempati dan hadir mendampingi ibu, bayi, keluarga, serta masyarakat dengan pendekatan humanis.' },
      { title: 'Berintegritas', description: 'Menjunjung tinggi etika profesi, kejujuran, dan tanggung jawab dalam setiap asuhan kebidanan.' }
    ]
  }
};
