@extends('front.base')

@section('content')
    <!-- hero section -->

    <section
      class="relative min-h-[90vh] bg-linear-to-b from-[#2d74e5b9] to-primary text-primary pt-32 pb-40 px-6 lg:px-16 overflow-visible flex flex-col items-center text-center"
    >
      <div
        class="absolute -top-40 -right-10 w-110 h-120 bg-[#a5bef4] rounded-full blur-[90px] opacity-70"
      ></div>
      <div
        class="absolute -top-40 -left-10 w-110 h-120 bg-[#9cb5eb] rounded-full blur-[90px] opacity-70"
      ></div>

      <div class="absolute top-40 left-10 md:left-20 animate-bounce opacity-70">
        <img src="asset/book.png" class="w-12" alt="" />
      </div>
      <div
        class="absolute top-45 right-13 md:right-20 animate-bounce opacity-70"
      >
        <img src="{{ asset('asset/gradution.png') }}" class="w-14" alt="" />
      </div>

      <div class="max-w-4xl mx-auto z-10">
        <h1
          class="text-white font-plus-jakarta-sans text-4xl md:text-6xl lg:text-7xl font-extrabold leading-tight mb-6 tracking-tight"
        >
          Temukan buku, <br class="hidden md:block" />
          jelajahi dunia
        </h1>

        <p
          class="text-white/80 text-base md:text-lg max-w-2xl mx-auto mb-10 leading-relaxed font-plus-jakarta-sans"
        >
          Mulai perjalananmu dengan menemukan buku yang tepat. Jelajahi dunia
          pengetahuan dengan cara yang lebih mudah dan praktis.
        </p>
        <div
          class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-16 font-plus-jakarta-sans"
        >
          <a
            href="all books.html"
            class="bg-[#244179] text-white tracking-wider px-33 py-2.5 lg:py-5 lg:px-14 rounded-2xl font-bold text-lg shadow hover:shadow-indigo-500/40 hover:-translate-y-1 transition duration-300"
          >
            Lihat koleksi
          </a>

          <a
            href="#"
            class="bg-white/10 text-white border border-white/30 backdrop-blur-md px-30 py-2.5 lg:py-5 lg:px-14 rounded-2xl font-bold text-lg hover:bg-white/20 hover:-translate-y-1 transition duration-300"
          >
            Cara meminjam
          </a>
        </div>
      </div>

      <div
        class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 z-30 w-full max-w-4xl px-6"
      >
        <div class="relative flex flex-col items-center">
          <div
            class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-yellow-400/20 blur-[100px]"
          ></div>

          <img
            src="asset/books.png"
            alt="Opened Book Illustration"
            class="w-full max-w-[700px] drop-shadow-[0_45px_50px_rgba(0,0,0,0.4)] transition-transform duration-700 hover:scale-105"
          />
        </div>
      </div>

      <div class="absolute bottom-0 left-0 w-full fill-[#FDF2F4] z-20">
        <svg viewBox="0 0 1440 120" xmlns="http://www.w3.org/2000/svg">
          <path
            d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"
          ></path>
        </svg>
      </div>
    </section>
    <!-- about section -->

    <section
      id="about"
      class="bg-[#FDF2F4] py-20 px-6 lg:px-16 font-['Plus_Jakarta_Sans']"
    >
      <div class="max-w-7xl mx-auto mt-8 lg:mt-20">
        <div
          class="flex flex-col md:flex-row justify-between items-start gap-8 mb-16"
        >
          <h2
            class="text-5xl md:text-6xl font-montserrat font-extrabold text-primary leading-tight tracking-tight"
          >
            About <br />
            BookSpace
          </h2>
          <p
            class="text-gray-600 text-lg md:text-xl max-w-xl font-plus-jakarta-sans tracking-wider leading-relaxed"
          >
            BookSpace menghubungkan ribuan koleksi buku dengan pembaca modern.
            Kami percaya akses mudah ke buku adalah kunci masa depan yang lebih
            cerdas dan inspiratif.
          </p>
        </div>

        <div
          class="bg-[#EFA3B5] rounded-[40px] pb-8 pt-2 pl-5 pr-5 md:p-12 flex flex-col md:flex-row items-center gap-10 shadow-sm"
        >
          <div class="w-full md:w-1/2 flex justify-center">
            <div class="relative hidden md:block">
              <img
                src="{{ asset('asset/hand.png') }}"
                alt="Hand holding a stack of books"
                class="w-full max-w-md drop-shadow-2xl object-contain"
              />
            </div>
          </div>

          <div
            class="w-full md:w-1/2 bg-white rounded-4xl p-10 md:p-12 flex flex-col md:flex-row items-center gap-8 shadow-inner"
          >
            <div
              class="border-r-0 md:border-r-2 border-gray-100 pr-0 md:pr-8 text-center md:text-left"
            >
              <h3
                class="text-3xl font-montserrat font-extrabold text-primary leading-tight"
              >
                The <br />
                BookSpace
              </h3>
            </div>

            <div class="flex flex-col gap-6 font-plus-jakarta-sans">
              <div class="flex items-start gap-4">
                <div class="mt-1 text-primary">
                  <div class="text-2xl text-primary">
                    <i class="ri-pencil-line text-2xl lg:text-3xl"></i>
                  </div>
                </div>
                <p class="text-sm text-gray-500 leading-snug">
                  Catat dan simpan kutipan favoritmu langsung di aplikasi dengan
                  fitur Smart Note yang terintegrasi
                </p>
              </div>

              <div class="flex items-start gap-4">
                <div class="text-2xl text-primary">
                  <i class="ri-bookmark-3-line text-2xl lg:text-3xl"></i>
                </div>
                <p class="text-sm text-gray-500 leading-snug">
                  Akses lebih dari 50.000+ judul buku dari berbagai genre, mulai
                  dari edukasi hingga literatur klasik dunia.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- koleksi terbaru -->
    <section class="py-20 px-6 lg:px-16 bg-[#FDF2F4]">
      <div class="max-w-6xl mx-auto px-6">
        <!-- Title -->
        <header class="text-center mb-12">
          <h2 class="text-4xl font-bold text-primary font-montserrat text-">
            Koleksi Terbaru
          </h2>
          <div class="w-12 h-1 bg-gray-300 mx-auto mt-2 rounded"></div>
        </header>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
          <!-- card 1 -->
          @forelse ($books as $book)
            <article class="relative bg-white rounded-[2.5rem] shadow-lg border border-gray-50 overflow-hidden group">
                <!-- Backgroundg radient Atas -->
                <div class="absolute top-0 left-0 w-full h-32 bg-linear-to-br from-[#CCCAFC] to-[#F7CDFC] opacity-80 z-0"></div>

                <div class="relative z-10 flex flex-col items-center">
                    
                        <div class="relative pt-8 px-6 min-h-62.5 w-full flex items-center justify-center">
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover Buku" class="relative w-34 rounded-lg z-20 shadow-2xl transition-all duration-500 group-hover:scale-110 group-hover:rotate-2"/>
                        </div>
                    
                <div class="p-8 text-center w-full font-plus-jakarta-sans bg-white">
                    <h3 class="text-xl font-extrabold text-primary capitalize leading-tight mb-1">{{$book->title}}</h3>
                    <p class="text-sm text-gray-400 italic mb-1">{{ $book->author }}</p>
                    <p class="text-base font-medium text-primary/70 mb-8">{{ $book->category->name }} </p>
                    <p class="text-base font-medium text-primary/70 mb-8">{{ $book->year }} </p>

                
                    <a href="{{ route ('book.detail.front', $book->id) }}" class="inline-block w-full bg-[#2d3e6f] text-white py-3.5 rounded-2xl px-7 font-bold text-sm hover:bg-primary transition-all shadow-[0_4px_14px_0_rgba(45,62,111,0.3)]">
                    Lihat Detail
                    </a>
                </div>
                </div>
            </article>
           @empty
                <p>belum ada buku terbaru</p>   
            @endforelse
        </div>
      </div>
    </section>

    <!-- genre favorite -->
    <section class="bg-[#FDF2F4] py-20 px-6 lg:px-16 font-plus-jakarta-sans">
      <div
        class="max-w-7xl mx-auto bg-white rounded-[40px] p-10 md:p-16 shadow-sm border border-gray-100"
      >
        <div class="mb-10">
          <span
            class="inline-block px-4 py-1.5 bg-[#ebf4f4] text-text font-montserrat text-xs font-extrabold uppercase tracking-widest rounded-full mb-4"
          >
            Pilih Genre Favoritmu
          </span>
          <h2 class="text-3xl md:text-4xl font-extrabold text-primary">
            Semua genre, satu tempat
          </h2>
        </div>

        <div class="flex flex-wrap gap-4">
          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#F4F3FF] text-[#7C74FF] border border-[#DEDCFF] rounded-full font-bold transition-all"
            >
              <span>📚</span> Fiksi & Sastra
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-primary mb-2">Fiksi & Sastra</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Jelajahi dunia imajinasi melalui novel, puisi, dan prosa dari
                penulis legendaris hingga kontemporer.
              </p>
              <a
                href="all books.html"
                class="block text-center w-full py-2 bg-[#7C74FF] text-white text-xs font-bold rounded-lg hover:bg-[#685fff] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#E6F9F4] text-[#1D9B7F] border border-[#A3EEDF] rounded-full font-bold transition-all"
            >
              <span>💼</span> Bisnis
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-priborder-primary mb-2">Bisnis</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Pelajari strategi pemasaran, manajemen keuangan, hingga rahasia
                sukses para pemimpin bisnis dunia.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#1D9B7F] text-white text-xs font-bold rounded-lg hover:bg-[#168a71] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#FFF0F3] text-[#FF6B81] border border-[#FFD1DA] rounded-full font-bold transition-all"
            >
              <span>⏳</span> Sejarah
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Sejarah</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Buka jendela masa lalu dan pelajari peristiwa besar yang
                membentuk peradaban manusia saat ini.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#FF6B81] text-white text-xs font-bold rounded-lg hover:bg-[#e05669] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#FFF9E6] text-[#D4A017] border border-[#FFE7A3] rounded-full font-bold transition-all"
            >
              <span>🌱</span> Pengembangan Diri
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Pengembangan Diri</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Temukan motivasi dan panduan praktis untuk meningkatkan kualitas
                hidup serta potensi diri kamu.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#D4A017] text-white text-xs font-bold rounded-lg hover:bg-[#b88a14] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#EBF5FF] text-[#2D64E5] border border-[#B8D4FF] rounded-full font-bold transition-all"
            >
              <span>🎓</span> Pendidikan
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Pendidikan</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Kumpulan referensi akademis dan materi pembelajaran untuk
                mendukung studi dan riset kamu.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#2D64E5] text-white text-xs font-bold rounded-lg hover:bg-[#1e4dbd] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#F0FFF4] text-[#2F855A] border border-[#C6F6D5] rounded-full font-bold transition-all"
            >
              <span>📖</span> Novel
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Novel</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Dari romansa hingga misteri, temukan cerita seru yang akan
                menemani waktu santai kamu.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#2F855A] text-white text-xs font-bold rounded-lg hover:bg-[#225e3f] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#FFF5F5] text-[#E53E3E] border border-[#FED7D7] rounded-full font-bold transition-all"
            >
              <span>🎨</span> Seni & Desain
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Seni & Desain</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Inspirasi visual, teknik menggambar, hingga tren desain grafis
                terbaru ada di sini.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#E53E3E] text-white text-xs font-bold rounded-lg hover:bg-[#c53030] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>

          <div class="relative group">
            <button
              class="flex items-center gap-2 px-6 py-3 bg-[#E6FFFA] text-[#319795] border border-[#B2F5EA] rounded-full font-bold transition-all"
            >
              <span>💻</span> Teknologi
            </button>
            <div
              class="absolute bottom-full left-0 mb-4 w-64 p-5 bg-white rounded-2xl shadow-2xl border border-gray-100 invisible opacity-0 scale-95 group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out z-50 origin-bottom-left"
            >
              <h4 class="font-bold text-[#1C2B5B] mb-2">Teknologi</h4>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">
                Tetap update dengan dunia IT, pemrograman, AI, dan perkembangan
                teknologi digital masa kini.
              </p>
              <a
                href="#"
                class="block text-center w-full py-2 bg-[#319795] text-white text-xs font-bold rounded-lg hover:bg-[#287977] transition-colors"
              >
                Lihat koleksi buku
              </a>
              <div
                class="absolute -bottom-2 left-8 w-4 h-4 bg-white border-b border-r border-gray-100 rotate-45"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- testimoni -->
    <section
      class="bg-[#FDF2F4] py-24 px-6 lg:px-16 font-plus-jakarta-sans overflow-hidden"
    >
      <div
        class="max-w-7xl mx-auto flex flex-col md:flex-row items-center px-6 gap-16"
      >
        <div class="w-full md:w-1/2 space-y-6">
          <div class="space-y-4">
            <span
              class="inline-block px-4 py-1.5 bg-[#F4F3FF] text-text font-montserrat text-xs font-extrabold uppercase tracking-widest rounded-full"
            >
              Testimoni Pengguna
            </span>
            <h2
              class="text-4xl md:text-5xl font-extrabold text-primary leading-tight"
            >
              Apa kata mereka <br />
              tentang BookSpace?
            </h2>
            <p class="text-gray-500 text-lg leading-relaxed max-w-md">
              Dengarkan langsung pengalaman dari ribuan pembaca setia kami yang
              telah bertransformasi melalui literatur digital.
            </p>
          </div>

          <div class="flex gap-4 pt-4">
            <label
              for="t-1"
              class="w-12 h-12 flex items-center justify-center rounded-full border-2 border-primary text-priborder-primary hover:bg-priborder-primary hover:text-white cursor-pointer transition-all"
            >
              1
            </label>
            <label
              for="t-2"
              class="w-12 h-12 flex items-center justify-center rounded-full border-2 border-primary text-priborder-primary hover:bg-priborder-primary hover:text-white cursor-pointer transition-all"
            >
              2
            </label>
            <label
              for="t-3"
              class="w-12 h-12 flex items-center justify-center rounded-full border-2 border-primary text-priborder-primary hover:bg-priborder-primary hover:text-white cursor-pointer transition-all"
            >
              3
            </label>
            <label
              for="t-3"
              class="w-25 h-12 flex items-center justify-center rounded-full border-2 border-primary text-priborder-primary hover:bg-priborder-primary hover:text-white cursor-pointer transition-all"
            >
              see all <i class="ri-arrow-right-line"></i>
            </label>
          </div>
        </div>
        <div
          class="relative w-full md:w-1/2 h-100 flex items-center justify-center"
        >
          <input
            type="radio"
            name="testimonial"
            id="t-1"
            class="hidden"
            checked
          />
          <input type="radio" name="testimonial" id="t-2" class="hidden" />
          <input type="radio" name="testimonial" id="t-3" class="hidden" />

          <label
            for="t-1"
            class="absolute w-[85%] md:w-100 transition-all duration-500 cursor-pointer card-stack"
            id="card-1"
          >
            <div
              class="bg-white rounded-[40px] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-50 flex flex-col items-center text-center"
            >
              <div
                class="w-20 h-20 bg-[#E8E7FF] rounded-2xl mb-6 overflow-hidden border-4 border-white shadow-md"
              >
                <img src="asset/user.png" class="w-full h-full object-cover" />
              </div>
              <p class="text-[#1C2B5B] italic leading-relaxed mb-6 font-medium">
                "Aplikasi ini sangat membantu saya menemukan referensi buku
                kuliah dengan sangat cepat. Tampilannya sangat modern!"
              </p>
              <h4 class="font-bold text-[#1C2B5B]">Andi Wijaya</h4>
              <span
                class="text-xs text-[#7C74FF] font-bold uppercase tracking-widest"
                >Mahasiswa IT</span
              >
            </div>
          </label>

          <label
            for="t-2"
            class="absolute w-[85%] md:w-100 transition-all duration-500 cursor-pointer card-stack"
            id="card-2"
          >
            <div
              class="bg-white rounded-[40px] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-50 flex flex-col items-center text-center"
            >
              <div
                class="w-20 h-20 bg-[#FFF0F3] rounded-2xl mb-6 overflow-hidden border-4 border-white shadow-md"
              >
                <img
                  src="asset/user 2.png"
                  alt="User"
                  class="w-full h-full object-cover"
                />
              </div>
              <p class="text-[#1C2B5B] italic leading-relaxed mb-6 font-medium">
                "Fitur Smart Note-nya juara banget! Saya bisa simpan kutipan
                penting tanpa harus buka aplikasi catatan lain."
              </p>
              <h4 class="font-bold text-[#1C2B5B]">Siti Aminah</h4>
              <span
                class="text-xs text-[#FF6B81] font-bold uppercase tracking-widest"
                >Penulis Blog</span
              >
            </div>
          </label>

          <label
            for="t-3"
            class="absolute w-[85%] md:w-100 transition-all duration-500 cursor-pointer card-stack"
            id="card-3"
          >
            <div
              class="bg-white rounded-[40px] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-50 flex flex-col items-center text-center"
            >
              <div
                class="w-20 h-20 bg-[#E6F9F4] rounded-2xl mb-6 overflow-hidden border-4 border-white shadow-md"
              >
                <img
                  src="asset/user.png"
                  alt="User"
                  class="w-full h-full object-cover"
                />
              </div>
              <p class="text-[#1C2B5B] italic leading-relaxed mb-6 font-medium">
                "Koleksi bukunya sangat lengkap. Pengalaman meminjam buku jadi
                jauh lebih menyenangkan dan praktis."
              </p>
              <h4 class="font-bold text-[#1C2B5B]">Budi Santoso</h4>
              <span
                class="text-xs text-[#1D9B7F] font-bold uppercase tracking-widest"
                >UI/UX Designer</span
              >
            </div>
          </label>
        </div>
      </div>
    </section>
    <!-- logic testimoni -->
    <style>
      /* CSS Logic for Stacking Effect */
      #t-1:checked ~ #card-1 {
        z-index: 3;
        transform: scale(1) translateY(0);
        opacity: 1;
      }
      #t-1:checked ~ #card-2 {
        z-index: 2;
        transform: scale(0.9) translateY(40px);
        opacity: 0.6;
      }
      #t-1:checked ~ #card-3 {
        z-index: 1;
        transform: scale(0.8) translateY(80px);
        opacity: 0.3;
      }

      #t-2:checked ~ #card-2 {
        z-index: 3;
        transform: scale(1) translateY(0);
        opacity: 1;
      }
      #t-2:checked ~ #card-3 {
        z-index: 2;
        transform: scale(0.9) translateY(40px);
        opacity: 0.6;
      }
      #t-2:checked ~ #card-1 {
        z-index: 1;
        transform: scale(0.8) translateY(80px);
        opacity: 0.3;
      }

      #t-3:checked ~ #card-3 {
        z-index: 3;
        transform: scale(1) translateY(0);
        opacity: 1;
      }
      #t-3:checked ~ #card-1 {
        z-index: 2;
        transform: scale(0.9) translateY(40px);
        opacity: 0.6;
      }
      #t-3:checked ~ #card-2 {
        z-index: 1;
        transform: scale(0.8) translateY(80px);
        opacity: 0.3;
      }
    </style>

    <!-- cara meminjam -->
    <section class="bg-[#FDF2F4] py-24 px-6 lg:px-16 w-full overflow-hidden">
      <div class="flex flex-col lg:flex-row items-center gap-16">
        <div class="w-full lg:w-1/2 space-y-12">
          <div class="space-y-4">
            <span
              class="text-text font-montserrat font-bold uppercase tracking-widest text-lg"
              >Cara Pinjam</span
            >
            <h2
              class="text-[#1C2B5B] text-4xl md:text-5xl font-extrabold leading-tight"
            >
              Mudah dalam <br />
              3 langkah cepat
            </h2>
          </div>

          <div class="relative space-y-12">
            <div
              class="absolute left-6 top-4 bottom-4 w-0.5 bg-linear-to-b from-[#7C74FF] via-[#A8A4FF] to-[#F3F2FF]"
            ></div>

            <div class="relative flex items-start gap-8 group">
              <div
                class="flex-shrink-0 w-12 h-12 bg-[#7C74FF] rounded-full flex items-center justify-center text-white font-bold z-10 shadow-lg shadow-indigo-200 group-hover:scale-110 transition-transform"
              >
                1
              </div>
              <div class="space-y-2">
                <h3 class="text-[#1C2B5B] text-xl font-bold">Pilih Buku</h3>
                <p class="text-gray-500 leading-relaxed">
                  Jelajahi ribuan koleksi buku favoritmu dari berbagai genre.
                  Gunakan fitur filter untuk menemukan bacaan yang paling pas
                  dengan mood-mu hari ini.
                </p>
              </div>
            </div>

            <div class="relative flex items-start gap-8 group">
              <div
                class="flex-shrink-0 w-12 h-12 bg-white border-2 border-[#7C74FF] rounded-full flex items-center justify-center text-[#7C74FF] font-bold z-10 shadow-md group-hover:scale-110 transition-transform"
              >
                2
              </div>
              <div class="space-y-2">
                <h3 class="text-[#1C2B5B] text-xl font-bold">Isi Data Diri</h3>
                <p class="text-gray-500 leading-relaxed">
                  Lengkapi formulir peminjaman singkat. Cukup masukkan Nomor
                  Telpon dan durasi pinjam yang kamu inginkan (7 atau 14 hari).
                </p>
              </div>
            </div>

            <div class="relative flex items-start gap-8 group">
              <div
                class="flex-shrink-0 w-12 h-12 bg-white border-2 border-[#10B981] rounded-full flex items-center justify-center text-[#10B981] font-bold z-10 shadow-md group-hover:scale-110 transition-transform"
              >
                3
              </div>
              <div class="space-y-2">
                <h3 class="text-[#1C2B5B] text-xl font-bold">Ambil Buku</h3>
                <p class="text-gray-500 leading-relaxed">
                  Pesananmu siap! Kamu bisa langsung mengambil buku fisik di
                  perpustakaan terdekat atau gunakan layanan antar langsung ke
                  rumahmu.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="w-full lg:w-1/2">
          <div
            class="bg-[#0F172A] backdrop-blur-2xl rounded-[48px] p-10 shadow-2xl relative overflow-hidden group"
          >
            <div
              class="absolute -top-20 -right-20 w-64 h-64 bg-[#7C74FF]/20 blur-[100px] rounded-full"
            ></div>
            <div
              class="absolute -bottom-20 -left-20 w-64 h-64 bg-emerald-500/10 blur-[100px] rounded-full"
            ></div>

            <div class="relative z-10 space-y-8 font-plus-jakarta-sans">
              <h4
                class="text-white font-plus-jakarta-sans font-black text-2xl uppercase tracking-wider"
              >
                Info Peminjaman
              </h4>

              <div class="space-y-6">
                <div
                  class="flex items-center gap-5 p-5 bg-white border-4 rounded-[2rem] shadow-[8px_8px_0px_0px_rgba(124,116,255,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all cursor-default"
                >
                  <div
                    class="w-14 h-14 bg-[#7C74FF]/20 border-2 border-[#102C62] rounded-2xl flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(16,44,98,1)]"
                  >
                    📚
                  </div>
                  <div>
                    <p
                      class="text-[#102C62]/50 font-black text-xs uppercase tracking-tight"
                    >
                      Maks. peminjaman
                    </p>
                    <p class="text-[#102C62] font-black text-xl">
                      3 buku sekaligus
                    </p>
                  </div>
                </div>

                <div
                  class="flex items-center gap-5 p-5 bg-white border-4 border-[#102C62] rounded-[2rem] shadow-[8px_8px_0px_0px_rgba(255,214,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all cursor-default"
                >
                  <div
                    class="w-14 h-14 bg-[#FFD600]/20 border-2 border-[#102C62] rounded-2xl flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(16,44,98,1)]"
                  >
                    📅
                  </div>
                  <div>
                    <p
                      class="text-[#102C62]/50 font-black text-xs uppercase tracking-tight"
                    >
                      Durasi pinjam
                    </p>
                    <p class="text-[#102C62] font-black text-xl">
                      7 atau 14 hari
                    </p>
                  </div>
                </div>

                <div
                  class="flex items-center gap-5 p-5 bg-white border-4 border-[#102C62] rounded-[2rem] shadow-[8px_8px_0px_0px_rgba(45,116,229,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all cursor-default"
                >
                  <div
                    class="w-14 h-14 bg-[#2D74E5]/20 border-2 border-[#102C62] rounded-2xl flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(16,44,98,1)]"
                  >
                    🛵
                  </div>
                  <div>
                    <p
                      class="text-[#102C62]/50 font-black text-xs uppercase tracking-tight"
                    >
                      Antar ke rumah
                    </p>
                    <p class="text-[#102C62] font-black text-xl">
                      Gratis, min. 2 buku
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--FAQ-->
    <section
      class="bg-[#FDF2F4] py-24 relative overflow-hidden font-plus-jakarta-sans"
    >
      <div
        class="absolute top-[-30%] -left-20 w-80 h-175 bg-[#B3E5FA] rounded-full blur-[120px] opacity-60 -z-10 pointer-events-none"
      ></div>
      <div
        class="absolute -bottom-20 -right-20 w-100 h-125 bg-[#D4CAF8] rounded-full blur-[110px] opacity-60 -z-10 pointer-events-none"
      ></div>

      <div
        class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row gap-16"
      >
        <div class="md:w-1/3 flex flex-col items-start">
          <h2
            class="text-[#102C62] text-5xl md:text-6xl font-black uppercase leading-none mb-6"
          >
            FAQ<span class="text-[#2D74E5]">.</span>
          </h2>
          <p class="text-[#102C62]/70 font-bold text-xl mb-10 max-w-sm">
            Segala hal yang perlu kamu ketahui sebelum memulai perjalanan
            literasimu bersama BookSpace.
          </p>

          <a
            href="all books.html"
            class="bg-[#FFD600] text-[#102C62] border-4 border-[#102C62] px-10 py-4 rounded-2xl font-black text-xl shadow-[6px_6px_0px_0px_rgba(16,44,98,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"
          >
            Lihat Semua
          </a>
        </div>

        <div class="md:w-2/3 space-y-6">
          <div
            class="bg-white/40 backdrop-blur-xl border-4 border-[#102C62] rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_0px_rgba(124,116,255,1)]"
          >
            <input type="checkbox" id="faq-1" class="peer hidden" checked />
            <label
              for="faq-1"
              class="flex justify-between items-center p-8 cursor-pointer group hover:bg-white/20 transition-colors"
            >
              <span class="text-[#102C62] font-black text-xl"
                >Siapa saja yang bisa meminjam di sini?</span
              >
              <div
                class="w-10 h-10 bg-white/60 backdrop-blur-sm border-2 border-[#102C62] rounded-xl flex items-center justify-center shadow-[3px_3px_0px_0px_rgba(16,44,98,1)] group-hover:bg-[#FFD600] transition-all"
              >
                <i
                  class="ri-add-line text-2xl font-black text-[#102C62] transition-transform duration-300 peer-checked:rotate-45"
                ></i>
              </div>
            </label>
            <div
              class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out peer-checked:max-h-40 border-t-0 peer-checked:border-t-4 border-[#102C62]"
            >
              <p
                class="p-8 text-[#102C62]/80 font-bold text-lg leading-relaxed bg-white/30"
              >
                BookSpace terbuka untuk seluruh siswa dan pengajar yang ingin
                mengeksplorasi ilmu pengetahuan secara digital maupun fisik.
              </p>
            </div>
          </div>

          <div
            class="bg-white/40 backdrop-blur-xl border-4 border-[#102C62] rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_0px_rgba(255,214,0,1)]"
          >
            <input type="checkbox" id="faq-2" class="peer hidden" />
            <label
              for="faq-2"
              class="flex justify-between items-center p-8 cursor-pointer group hover:bg-white/20 transition-colors"
            >
              <span class="text-[#102C62] font-black text-xl"
                >Apa saja kategori buku yang tersedia?</span
              >
              <div
                class="w-10 h-10 bg-white/60 backdrop-blur-sm border-2 border-[#102C62] rounded-xl flex items-center justify-center shadow-[3px_3px_0px_0px_rgba(16,44,98,1)] group-hover:bg-[#7C74FF] transition-all"
              >
                <i
                  class="ri-add-line text-2xl font-black text-[#102C62] transition-transform duration-300"
                ></i>
              </div>
            </label>
            <div
              class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out peer-checked:max-h-40 border-t-0 peer-checked:border-t-4 border-[#102C62]"
            >
              <p
                class="p-8 text-[#102C62]/80 font-bold text-lg leading-relaxed bg-white/30"
              >
                Mulai dari Web Development, UI/UX Design, Sains, hingga Fiksi
                populer tersedia di katalog kami.
              </p>
            </div>
          </div>

          <div
            class="bg-white/40 backdrop-blur-xl border-4 border-[#102C62] rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_0px_rgba(45,116,229,1)]"
          >
            <input type="checkbox" id="faq-3" class="peer hidden" />
            <label
              for="faq-3"
              class="flex justify-between items-center p-8 cursor-pointer group hover:bg-white/20 transition-colors"
            >
              <span class="text-[#102C62] font-black text-xl"
                >Apakah peminjaman buku dikenakan biaya?</span
              >
              <div
                class="w-10 h-10 bg-white/60 backdrop-blur-sm border-2 border-[#102C62] rounded-xl flex items-center justify-center shadow-[3px_3px_0px_0px_rgba(16,44,98,1)] group-hover:bg-emerald-400 transition-all"
              >
                <i
                  class="ri-add-line text-2xl font-black text-[#102C62] transition-transform duration-300"
                ></i>
              </div>
            </label>
            <div
              class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out peer-checked:max-h-40 border-t-0 peer-checked:border-t-4 border-[#102C62]"
            >
              <p
                class="p-8 text-[#102C62]/80 font-bold text-lg leading-relaxed bg-white/30"
              >
                Layanan kami sepenuhnya gratis untuk mendukung gerakan literasi
                sekolah.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- kontak -->
    <section class="bg-[#FDF2F4] py-24 px-6 lg:px-16 w-full overflow-hidden">
      <div class="flex flex-col lg:flex-row gap-12 items-start">
        <div class="w-full lg:w-5/12 relative group">
          <div
            class="absolute inset-0 bg-[#1C2B5B] translate-x-3 translate-y-3 rounded-4xl transition-transform group-hover:translate-x-1 group-hover:translate-y-1"
          ></div>

          <div
            class="relative bg-white border-4 border-[#1C2B5B] rounded-4xl p-10 lg:p-5 h-full space-y-10 overflow-hidden"
          >
            <div
              class="absolute top-0 right-0 w-32 h-32 opacity-10"
              style="
                background-image: radial-gradient(#1c2b5b 2px, transparent 2px);
                background-size: 10px 10px;
              "
            ></div>

            <div class="space-y-4">
              <h2 class="text-[#1C2B5B] text-4xl font-extrabold tracking-tight">
                Kunjungi Perpustakaan Fisik Kami
              </h2>
              <p class="text-gray-500 font-medium">
                Kami selalu terbuka untuk diskusi buku dan literasi secara
                langsung.
              </p>
            </div>

            <div class="space-y-6">
              <div class="flex items-start gap-4">
                <div
                  class="w-10 h-10 bg-[#7C74FF]/10 rounded-xl flex items-center justify-center text-[#7C74FF] flex-shrink-0"
                >
                  <i class="ri-map-pin-2-fill"></i>
                </div>
                <p class="text-[#1C2B5B] font-semibold leading-relaxed">
                  Jl. Literasi Bangsa No. 123, Jakarta Selatan, 12345
                </p>
              </div>

              <div class="flex items-start gap-4">
                <div
                  class="w-10 h-10 bg-[#FF6B81]/10 rounded-xl flex items-center justify-center text-[#FF6B81] flex-shrink-0"
                >
                  <i class="ri-time-fill"></i>
                </div>
                <div>
                  <p class="text-[#1C2B5B] font-semibold">
                    Senin - Jumat: 08:00 - 20:00
                  </p>
                  <p class="text-[#1C2B5B] font-semibold">
                    Sabtu - Minggu: 09:00 - 17:00
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div
                  class="w-10 h-10 bg-[#77ff6b]/10 rounded-xl flex items-center justify-center text-[#a5eb68] flex-shrink-0"
                >
                  <i class="ri-phone-fill"></i>
                </div>
                <div>
                  <p class="text-primary font-semibold">+62 812-3456-7890</p>
                </div>
              </div>
            </div>

            <a
              href="https://maps.google.com"
              target="_blank"
              class="inline-flex items-center gap-3 bg-[#7C74FF] text-white px-8 py-4 rounded-2xl font-bold border-b-4 border-[#5A51E6] hover:bg-[#635BFF] hover:border-b-0 hover:translate-y-1 transition-all"
            >
              <span>Lihat di Google Maps</span>
              <i class="ri-google-fill text-xl"></i>
            </a>
          </div>
        </div>

        <div class="w-full lg:w-7/12 flex flex-col gap-8">
          <!-- SWIPER CONTAINER -->
          <div
            class="swiper mySwiper h-[300px] lg:h-[500px] rounded-[32px] overflow-hidden border-4 border-[#1C2B5B]"
          >
            <div class="swiper-wrapper">
              <!-- SLIDE 1 -->
              <div class="swiper-slide relative group">
                <img
                  src="asset/librarie.png"
                  class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                />
                <div
                  class="absolute inset-0 bg-[#7C74FF]/10 mix-blend-multiply"
                ></div>

                <a
                  href="#"
                  class="absolute top-4 left-4 bg-white/40 hover:bg-white px-4 py-2 rounded-xl border-2 border-[#1C2B5B]/70 hover:border-[#1C2B5B] transition font-bold text-sm"
                >
                  Lokasi Kami
                </a>
              </div>

              <!-- SLIDE 2 -->
              <div class="swiper-slide relative group">
                <img
                  src="asset/librarie.png"
                  class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                />
                <div class="absolute inset-0 bg-[#FF6B81]/20"></div>
              </div>

              <!-- SLIDE 3 -->
              <div class="swiper-slide relative group">
                <img
                  src="asset/librarie.png"
                  class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                />
                <div class="absolute inset-0 bg-black/20"></div>
              </div>
            </div>
          </div>

          <div
            class="bg-[#FF6B81] border-4 border-[#1C2B5B] rounded-[32px] p-8 relative overflow-hidden group"
          >
            <form action="#" class="space-y-4 relative z-10">
              <h3
                class="text-white text-2xl font-montserrat font-black uppercase"
              >
                Chat kami
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input
                  type="text"
                  placeholder="Nama kamu..."
                  class="bg-white border-2 border-primary p-4 rounded-xl focus:translate-x-1 focus:translate-y-1 transition-all outline-none placeholder:text-gray-400 font-bold"
                />
                <input
                  type="email"
                  placeholder="Email kamu..."
                  class="bg-white border-2 border-primary p-4 rounded-xl focus:translate-x-1 focus:translate-y-1 transition-all outline-none placeholder:text-gray-400 font-bold"
                />
              </div>
              <button
                type="submit"
                class="w-full bg-primary text-white py-4 rounded-xl font-montserrat font-black uppercase tracking-widest hover:bg-white hover:text-primary transition-all border-2 border-transparent hover:border-primary"
              >
                Kirim Pesan Sekarang!
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <style>
      @keyframes bounce-slow {
        0%,
        100% {
          transform: translateY(0) rotate(0deg);
        }
        50% {
          transform: translateY(-10px) rotate(12deg);
        }
      }
      .animate-bounce-slow {
        animation: bounce-slow 3s infinite ease-in-out;
      }
    </style>

    <!-- footer -->
    <div class="bg-[#FDF2F4] h-24"></div>

    <footer
      class="bg-[#102C62] pt-2 pb-12 font-plus-jakarta-sans text-white relative"
    >
      <div
        class="absolute top-20 left-1/2 -translate-x-1/2 select-none pointer-events-none opacity-5"
      >
        <h2 class="text-[15rem] font-black tracking-tighter leading-none">
          BOOKSPACE
        </h2>
      </div>
      <div class="max-w-7xl mx-auto px-6">
        <section
          class="relative -mt-24 mb-10 bg-[#FFD600] border-4 border-black rounded-[2.5rem] p-6 md:p-10 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] flex flex-col md:flex-row items-center justify-between overflow-hidden"
        >
          <div class="z-10 md:w-3/5 text-center md:text-left">
            <h2
              class="text-black font-montserrat text-4xl md:text-5xl font-bold mb-4 leading-tight"
            >
              Yuk Kita Mulai !!
            </h2>
            <p
              class="text-black font-plus-jakarta-sans font-medium text-lg mb-8 opacity-90"
            >
              Siap menemukan buku favoritmu? Jelajahi dunia, mulai dari sini.
            </p>
            <button
              class="flex justify-center items-center gap-2 bg-[#000000] text-white px-8 py-3 rounded-2xl font-bold text-lg hover:bg-gray-900 transition-all shadow-[4px_4px_0px_0px_rgba(16,44,98,0.3)]"
            >
              chat disini
              <i class="ri-chat-smile-3-line text-2xl"></i>
            </button>
          </div>

          <div
            class="md:w-1/3 flex justify-center md:justify-end mt-8 md:mt-0 z-10"
          >
            <img
              src="asset/footer.png"
              alt="Mascot BookSpace"
              class="lg:w-90 mr-10 object-contain hidden md:block"
            />
          </div>
        </section>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 pt-10"></div>
      </div>

      <!-- tulisan nya -->
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16 items-start">
          <div class="lg:col-span-4 space-y-8">
            <div class="flex items-center gap-4">
              <div
                class="w-14 h-14 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center text-white text-3xl shadow-xl"
              >
                <i class="ri-book-3-line"></i>
              </div>
              <h2 class="text-3xl font-black tracking-tighter">BookSpace.</h2>
            </div>
            <div class="flex gap-4">
              <a
                href="#"
                class="w-12 h-12 bg-white border-2 border-black rounded-xl flex items-center justify-center text-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:shadow-none transition-all"
              >
                <i class="ri-instagram-line"></i>
              </a>
              <a
                href="#"
                class="w-12 h-12 bg-white border-2 border-black rounded-xl flex items-center justify-center text-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:shadow-none transition-all"
              >
                <i class="ri-twitter-x-line"></i>
              </a>
              <a
                href="#"
                class="w-12 h-12 bg-white border-2 border-black rounded-xl flex items-center justify-center text-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:shadow-none transition-all"
              >
                <i class="ri-linkedin-fill"></i>
              </a>
            </div>
          </div>

          <div class="lg:col-span-8 grid grid-cols-2 md:grid-cols-3 gap-10">
            <div class="space-y-6">
              <h4
                class="text-sm font-black uppercase tracking-[0.2em] text-white"
              >
                Quick Links
              </h4>
              <ul class="space-y-4 font-bold text-white/60">
                <li>
                  <a
                    href="#"
                    class="hover:text-white transition-colors flex items-center gap-2"
                    >About <i class="ri-arrow-right-up-line text-xs"></i
                  ></a>
                </li>
                <li>
                  <a
                    href="#"
                    class="hover:text-white transition-colors flex items-center gap-2"
                    >Careers <i class="ri-arrow-right-up-line text-xs"></i
                  ></a>
                </li>
                <li>
                  <a
                    href="#"
                    class="hover:text-white transition-colors flex items-center gap-2"
                    >Contact <i class="ri-arrow-right-up-line text-xs"></i
                  ></a>
                </li>
              </ul>
            </div>

            <div class="space-y-6">
              <h4
                class="text-sm font-black uppercase tracking-[0.2em] text-white"
              >
                Office
              </h4>
              <p class="text-white/60 font-bold leading-relaxed">
                Papaverhof 21<br />1032 LX Amsterdam<br />
                <a
                  href="#"
                  class="text-white underline underline-offset-4 decoration-2"
                  >Google Maps</a
                >
              </p>
            </div>

            <div class="space-y-6">
              <h4
                class="text-sm font-black uppercase tracking-[0.2em] text-white"
              >
                Get in touch
              </h4>
              <p class="text-white/60 font-bold leading-relaxed">
                hello@bookspace.co<br />
                <span class="text-white">send us a whatsapp*</span>
              </p>
            </div>
          </div>
        </div>

        <div
          class="pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-6"
        >
          <p class="text-white/40 font-bold text-sm">
            © Copyright 2026 BookSpace
          </p>
          <div
            class="flex items-center gap-8 text-xs font-black uppercase tracking-widest text-white/40"
          >
            <a href="#" class="hover:text-white">Privacy Policy</a>
          </div>
        </div>
      </div>
    </footer>

    @endsection

    <script src="main.js"></script>
  </body>
</html>
