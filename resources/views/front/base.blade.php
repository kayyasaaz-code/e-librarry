<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BookSpace</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css"
    />


    <!-- Styles / Scripts -->
           @vite(['resources/css/app.css', 'resources/css/landing.css' ,'resources/js/app.js'])
  </head>
  <body>
    <!-- nabar -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 w-[90%] max-w-7xl z-50">
      <div
        class="bg-white/80 backdrop-blur-md border-[3px] border-[#102C62] rounded-full px-6 py-3 flex items-center justify-between shadow-[8px_8px_0px_0px_rgba(16,44,98,1)]"
      >
        <a href="#" class="flex items-center gap-2 group">
          <div
            class="bg-[#FFD600] border-2 border-[#102C62] p-1.5 rounded-lg group-hover:rotate-6 transition-transform"
          >
            <img
              src="{{ asset('asset/navbar.png') }}"
              alt="BookSpace Logo"
              class="w-4 h-auto"
            />
          </div>
          <span class="font-black text-[#102C62] text-xl tracking-tighter"
            >BOOK<span class="text-[#2D74E5]">SPACE</span></span
          >
        </a>

        <div class="hidden lg:flex items-center gap-1">
          <a
            href="{{ route('all.books') }}"
            class="px-4 py-2 text-[#102C62] font-bold text-sm hover:bg-[#2D74E5]/10 rounded-full transition-all"
            >Koleksi</a
          >
          <a
            href="#"
            class="px-4 py-2 text-[#102C62] font-bold text-sm hover:bg-[#2D74E5]/10 rounded-full transition-all"
            >Kategori</a
          >
          <a
            href="#"
            class="px-4 py-2 text-[#102C62] font-bold text-sm hover:bg-[#2D74E5]/10 rounded-full transition-all"
            >Tentang</a
          >
          <a
            href="#"
            class="px-4 py-2 text-[#102C62] font-bold text-sm hover:bg-[#2D74E5]/10 rounded-full transition-all"
            >Lokasi</a
          >
        </div>

        <div class="flex items-center gap-4">
          <a
          href="{{ route('login') }}"
            class="hidden md:block px-6 py-2 cursor-pointer bg-[#FFD600] text-[#102C62] border-[3px] border-[#102C62] font-black text-sm rounded-full shadow-[4px_4px_0px_0px_rgba(16,44,98,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"
          >
            Login Admin
          </a>

          <button id="menuBtn" class="lg:hidden text-[#102C62] p-1">
            <i id="menuIcon" class="ri-menu-3-line text-2xl font-bold"></i>
          </button>
        </div>
      </div>
    </nav>
    <!-- mobile -->

    <div id="mobileMenu" class="fixed inset-0 z-60 hidden">
      <div
        id="overlay"
        class="absolute inset-0 bg-[#102C62]/20 backdrop-blur-sm opacity-0 transition-opacity duration-300"
      ></div>

      <div
        id="menuBox"
        class="absolute right-4 top-24 w-[80%] max-w-sm bg-white border-4 border-[#102C62] rounded-4xl p-8 shadow-[10px_10px_0px_0px_rgba(16,44,98,1)] transform translate-x-[120%] transition-transform duration-300"
      >
        <div class="flex flex-col gap-6">
          <div class="flex flex-col gap-4 font-black text-[#102C62]">
            <a
              href="{{ route('all.books') }}"
              class="flex items-center gap-3 px-4 py-2 hover:bg-[#2D74E5]/10 rounded-xl transition-all"
            >
              <i class="ri-stack-line cursor-pointer"></i> Koleksi
            </a>
            <a
              href="#"
              class="flex items-center gap-3 px-4 py-2 hover:bg-[#2D74E5]/10 rounded-xl transition-all"
            >
              <i class="ri-function-line"></i> Kategori
            </a>
            <a
              href="#"
              class="flex items-center gap-3 px-4 py-2 hover:bg-[#2D74E5]/10 rounded-xl transition-all"
            >
              <i class="ri-information-line"></i> Tentang
            </a>
            <a
              href="#"
              class="flex items-center gap-3 px-4 py-2 hover:bg-[#2D74E5]/10 rounded-xl transition-all"
            >
              <i class="ri-map-pin-2-line"></i> Lokasi
            </a>
          </div>

          <hr class="border-t-2 border-[#102C62]/10" />

          <a
          href="{{ route('admin.borrowings') }}"
            class="w-full px-6 py-4 bg-[#FFD600] cursor-pointer text-primary border-[3px] border-primtext-primary font-black rounded-2xl shadow-[5px_5px_0px_0px_rgba(16,44,98,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all"
          >
            LOGIN ADMIN
          </a>
        </div>
      </div>
    </div>

        @yield('content')
    </body>