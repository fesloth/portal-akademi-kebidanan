 .editorconfig                                      |   18 [32m+[m
 .env.example                                       |   76 [32m+[m
 .gitattributes                                     |   11 [32m+[m
 .gitignore                                         |   27 [32m+[m
 .npmrc                                             |    2 [32m+[m
 README.md                                          |   58 [32m+[m
 app/Console/Commands/CreateAdminCommand.php        |   89 [32m+[m
 .../Controllers/Admin/AnnouncementController.php   |  120 [32m+[m
 .../Admin/CommunityServiceController.php           |  231 [32m+[m
 .../Admin/DirectorMessageController.php            |   72 [32m+[m
 app/Http/Controllers/Admin/FacilityController.php  |  138 [32m+[m
 app/Http/Controllers/Admin/NewsController.php      |  154 [32m+[m
 app/Http/Controllers/Admin/ProfileController.php   |   39 [32m+[m
 .../Controllers/Admin/StudyProgramController.php   |  128 [32m+[m
 .../Controllers/Admin/VisionMissionController.php  |   68 [32m+[m
 app/Http/Controllers/AdminPageController.php       |   49 [32m+[m
 app/Http/Controllers/Auth/AdminAuthController.php  |   97 [32m+[m
 app/Http/Controllers/Concerns/ManagesUploads.php   |   27 [32m+[m
 app/Http/Controllers/Controller.php                |    8 [32m+[m
 app/Http/Controllers/PublicPageController.php      |  225 [32m+[m
 app/Http/Middleware/EnsureUserIsAdmin.php          |   24 [32m+[m
 .../Requests/Admin/StoreAnnouncementRequest.php    |   56 [32m+[m
 .../Admin/StoreCommunityServiceRequest.php         |   91 [32m+[m
 app/Http/Requests/Admin/StoreFacilityRequest.php   |   50 [32m+[m
 app/Http/Requests/Admin/StoreNewsRequest.php       |   62 [32m+[m
 .../Requests/Admin/StoreStudyProgramRequest.php    |   58 [32m+[m
 .../Requests/Admin/UpdateAnnouncementRequest.php   |   10 [32m+[m
 .../Admin/UpdateCommunityServiceRequest.php        |   24 [32m+[m
 .../Admin/UpdateDirectorMessageRequest.php         |   48 [32m+[m
 app/Http/Requests/Admin/UpdateFacilityRequest.php  |   20 [32m+[m
 .../Admin/UpdateInstitutionProfileRequest.php      |   56 [32m+[m
 app/Http/Requests/Admin/UpdateNewsRequest.php      |   22 [32m+[m
 .../Requests/Admin/UpdateStudyProgramRequest.php   |   20 [32m+[m
 .../Requests/Admin/UpdateVisionMissionRequest.php  |   47 [32m+[m
 app/Models/Announcement.php                        |   70 [32m+[m
 app/Models/CommunityService.php                    |  146 [32m+[m
 app/Models/Concerns/HasContentImage.php            |   45 [32m+[m
 app/Models/DirectorMessage.php                     |   42 [32m+[m
 app/Models/Facility.php                            |   28 [32m+[m
 app/Models/InstitutionProfile.php                  |   60 [32m+[m
 app/Models/News.php                                |   82 [32m+[m
 app/Models/StudyProgram.php                        |   31 [32m+[m
 app/Models/User.php                                |   59 [32m+[m
 app/Models/VisionMission.php                       |   31 [32m+[m
 app/Providers/AppServiceProvider.php               |   29 [32m+[m
 app/Support/AdminData.php                          |   43 [32m+[m
 app/Support/PortalData.php                         |   85 [32m+[m
 app/Support/SlugHelper.php                         |   36 [32m+[m
 artisan                                            |   18 [32m+[m
 bootstrap/app.php                                  |   30 [32m+[m
 bootstrap/cache/.gitignore                         |    2 [32m+[m
 bootstrap/providers.php                            |    7 [32m+[m
 composer.json                                      |   86 [32m+[m
 composer.lock                                      | 8618 [32m++++++++++++++++++++[m
 config/app.php                                     |  126 [32m+[m
 config/auth.php                                    |  117 [32m+[m
 config/cache.php                                   |  136 [32m+[m
 config/database.php                                |  184 [32m+[m
 config/filesystems.php                             |  106 [32m+[m
 config/logging.php                                 |  140 [32m+[m
 config/mail.php                                    |  118 [32m+[m
 config/queue.php                                   |  129 [32m+[m
 config/services.php                                |   38 [32m+[m
 config/session.php                                 |  233 [32m+[m
 database/.gitignore                                |    1 [32m+[m
 database/factories/UserFactory.php                 |   45 [32m+[m
 .../0001_01_01_000000_create_users_table.php       |   49 [32m+[m
 .../0001_01_01_000001_create_cache_table.php       |   35 [32m+[m
 .../0001_01_01_000002_create_jobs_table.php        |   59 [32m+[m
 ...23_000001_create_institution_profiles_table.php |   35 [32m+[m
 ...12_23_000002_create_director_messages_table.php |   29 [32m+[m
 ...6_12_23_000003_create_vision_missions_table.php |   29 [32m+[m
 ...26_12_23_000004_create_study_programs_table.php |   34 [32m+[m
 .../2026_12_23_000005_create_facilities_table.php  |   31 [32m+[m
 .../2026_12_23_000006_create_news_table.php        |   38 [32m+[m
 ...026_12_23_000007_create_announcements_table.php |   39 [32m+[m
 ...2_23_000008_create_community_services_table.php |   40 [32m+[m
 ...26_12_23_000009_add_is_admin_to_users_table.php |   25 [32m+[m
 database/seeders/AdminUserSeeder.php               |   27 [32m+[m
 database/seeders/AnnouncementSeeder.php            |   30 [32m+[m
 database/seeders/CommunityServiceSeeder.php        |   50 [32m+[m
 database/seeders/DatabaseSeeder.php                |   26 [32m+[m
 database/seeders/DirectorMessageSeeder.php         |   25 [32m+[m
 database/seeders/FacilitySeeder.php                |   24 [32m+[m
 database/seeders/InstitutionProfileSeeder.php      |   31 [32m+[m
 database/seeders/NewsSeeder.php                    |   29 [32m+[m
 database/seeders/StudyProgramSeeder.php            |   27 [32m+[m
 database/seeders/Support/PrototypeData.php         |  107 [32m+[m
 database/seeders/VisionMissionSeeder.php           |   23 [32m+[m
 docs/database.md                                   |  331 [32m+[m
 docs/prompt-autentikasi.md                         |  164 [32m+[m
 docs/prompt-blade-admin.md                         |  105 [32m+[m
 docs/prompt-blade-publik.md                        |   67 [32m+[m
 docs/prompt-crud-pengabdian.md                     |  168 [32m+[m
 docs/prompt-database.md                            |  158 [32m+[m
 docs/prompt-konfigurasi-frontend.md                |  201 [32m+[m
 package-lock.json                                  | 2288 [32m++++++[m
 package.json                                       |   23 [32m+[m
 phpunit.xml                                        |   37 [32m+[m
 public/.htaccess                                   |   25 [32m+[m
 public/assets/images/berita-kerjasama.png          |  Bin [31m0[m -> [32m1620806[m bytes
 public/assets/images/berita-seminar.png            |  Bin [31m0[m -> [32m1578996[m bytes
 public/assets/images/berita-wisuda.png             |  Bin [31m0[m -> [32m1906542[m bytes
 public/assets/images/direktur.png                  |  Bin [31m0[m -> [32m1399376[m bytes
 public/assets/images/fasilitas-lab.png             |  Bin [31m0[m -> [32m1534726[m bytes
 public/assets/images/fasilitas-perpustakaan.png    |  Bin [31m0[m -> [32m1583060[m bytes
 public/assets/images/fasilitas-ruang-kuliah.png    |  Bin [31m0[m -> [32m1688747[m bytes
 public/assets/images/fasilitas-ruang-praktik.png   |  Bin [31m0[m -> [32m1551474[m bytes
 public/assets/images/hero-campus.png               |  Bin [31m0[m -> [32m1552556[m bytes
 public/assets/images/ks-asi-eksklusif.png          |  Bin [31m0[m -> [32m1960423[m bytes
 public/assets/images/ks-detail-galeri-1.png        |  Bin [31m0[m -> [32m1746247[m bytes
 public/assets/images/ks-detail-galeri-2.png        |  Bin [31m0[m -> [32m1859832[m bytes
 public/assets/images/ks-detail-galeri-3.png        |  Bin [31m0[m -> [32m1633070[m bytes
 public/assets/images/ks-edukasi-ibu-hamil.png      |  Bin [31m0[m -> [32m1720664[m bytes
 public/assets/images/ks-edukasi-remaja.png         |  Bin [31m0[m -> [32m1623854[m bytes
 public/assets/images/ks-hero.png                   |  Bin [31m0[m -> [32m1715767[m bytes
 public/assets/images/ks-pemeriksaan-gratis.png     |  Bin [31m0[m -> [32m1888370[m bytes
 public/assets/images/ks-penyuluhan-gizi.png        |  Bin [31m0[m -> [32m1712972[m bytes
 public/assets/images/ks-posyandu-balita.png        |  Bin [31m0[m -> [32m1759231[m bytes
 public/assets/images/login-campus.png              |  Bin [31m0[m -> [32m1552556[m bytes
 public/assets/images/prodi-praktik.png             |  Bin [31m0[m -> [32m1520958[m bytes
 public/favicon.ico                                 |    0
 public/index.php                                   |   20 [32m+[m
 public/robots.txt                                  |    2 [32m+[m
 resources/css/app.css                              |  526 [32m++[m
 resources/data/admin.json                          |  323 [32m+[m
 resources/data/portal.json                         |  386 [32m+[m
 resources/js/admin.js                              |  199 [32m+[m
 resources/js/app.js                                |  175 [32m+[m
 resources/js/icons.js                              |  153 [32m+[m
 resources/views/admin/berita-form.blade.php        |  119 [32m+[m
 resources/views/admin/berita.blade.php             |  143 [32m+[m
 resources/views/admin/dashboard.blade.php          |  184 [32m+[m
 resources/views/admin/fasilitas-form.blade.php     |   92 [32m+[m
 resources/views/admin/fasilitas.blade.php          |  127 [32m+[m
 resources/views/admin/login.blade.php              |  121 [32m+[m
 resources/views/admin/partials/flash.blade.php     |   25 [32m+[m
 resources/views/admin/pengabdian/create.blade.php  |  147 [32m+[m
 resources/views/admin/pengabdian/edit.blade.php    |  149 [32m+[m
 resources/views/admin/pengabdian/index.blade.php   |  243 [32m+[m
 resources/views/admin/pengumuman-form.blade.php    |   95 [32m+[m
 resources/views/admin/pengumuman.blade.php         |  146 [32m+[m
 resources/views/admin/profil.blade.php             |  139 [32m+[m
 resources/views/admin/program-studi-form.blade.php |  110 [32m+[m
 resources/views/admin/program-studi.blade.php      |  125 [32m+[m
 resources/views/admin/sambutan.blade.php           |   80 [32m+[m
 resources/views/admin/visi-misi.blade.php          |  113 [32m+[m
 resources/views/components/admin/badge.blade.php   |   12 [32m+[m
 .../views/components/admin/breadcrumb.blade.php    |    6 [32m+[m
 .../views/components/admin/confirm-modal.blade.php |   31 [32m+[m
 .../views/components/admin/delete-modal.blade.php  |   23 [32m+[m
 .../views/components/admin/form/field.blade.php    |    8 [32m+[m
 .../views/components/admin/logout-modal.blade.php  |   21 [32m+[m
 resources/views/components/admin/modal.blade.php   |    7 [32m+[m
 resources/views/components/admin/sidebar.blade.php |   55 [32m+[m
 resources/views/components/admin/table.blade.php   |    3 [32m+[m
 resources/views/components/admin/topbar.blade.php  |   59 [32m+[m
 resources/views/layouts/admin-guest.blade.php      |   15 [32m+[m
 resources/views/layouts/admin.blade.php            |   34 [32m+[m
 resources/views/layouts/public.blade.php           |   22 [32m+[m
 resources/views/partials/footer.blade.php          |   69 [32m+[m
 resources/views/partials/navbar.blade.php          |   91 [32m+[m
 resources/views/partials/pagination.blade.php      |   43 [32m+[m
 resources/views/partials/topbar.blade.php          |   24 [32m+[m
 resources/views/public/berita/index.blade.php      |  140 [32m+[m
 resources/views/public/berita/show.blade.php       |   92 [32m+[m
 resources/views/public/fasilitas.blade.php         |  147 [32m+[m
 resources/views/public/home.blade.php              |  380 [32m+[m
 resources/views/public/kontak.blade.php            |  186 [32m+[m
 resources/views/public/pengabdian/index.blade.php  |  172 [32m+[m
 resources/views/public/pengabdian/show.blade.php   |  176 [32m+[m
 resources/views/public/pengumuman.blade.php        |  131 [32m+[m
 resources/views/public/profil.blade.php            |  255 [32m+[m
 resources/views/public/program-studi.blade.php     |  193 [32m+[m
 resources/views/welcome.blade.php                  |  223 [32m+[m
 routes/console.php                                 |    8 [32m+[m
 routes/web.php                                     |   95 [32m+[m
 storage/app/.gitignore                             |    4 [32m+[m
 storage/app/private/.gitignore                     |    2 [32m+[m
 storage/app/public/.gitignore                      |    2 [32m+[m
 storage/framework/.gitignore                       |   10 [32m+[m
 storage/framework/cache/.gitignore                 |    4 [32m+[m
 storage/framework/cache/data/.gitignore            |    2 [32m+[m
 storage/framework/cache/locks/.gitignore           |    2 [32m+[m
 storage/framework/sessions/.gitignore              |    2 [32m+[m
 storage/framework/testing/.gitignore               |    2 [32m+[m
 storage/framework/views/.gitignore                 |    2 [32m+[m
 storage/logs/.gitignore                            |    2 [32m+[m
 tests/Feature/AdminAuthenticationTest.php          |  224 [32m+[m
 tests/Feature/CommunityServiceAdminTest.php        |  506 [32m++[m
 tests/Feature/CommunityServicePublicTest.php       |  210 [32m+[m
 tests/Feature/CreateAdminCommandTest.php           |   61 [32m+[m
 tests/Feature/ExampleTest.php                      |   21 [32m+[m
 tests/Feature/PortalContentTest.php                |  407 [32m+[m
 tests/TestCase.php                                 |   10 [32m+[m
 tests/Unit/ExampleTest.php                         |   16 [32m+[m
 vite.config.js                                     |   27 [32m+[m
 197 files changed, 25734 insertions(+)
