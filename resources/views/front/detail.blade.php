@extends('front.base')

@section('content')
    <!-- isis -->
    <main class="bg-[#FDF2F4]">
        <section class="relative bg-[#FDF2F4] mt-30 px-6 lg:px-16 max-w-7xl mx-auto">
            <div class="bg-[#102C62] rounded-[3rem] overflow-hidden border-4 border-black shadow-[15px_15px_0px_0px_rgba(0,0,0,1)] flex flex-col md:flex-row p-8 md:p-12 gap-12 relative">
                
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 blur-[100px]"></div>

                <div class="relative z-10 w-full md:w-1/3 flex justify-center">
                    <img 
                        src="{{ asset('storage/' . $book->cover) }}"
                        alt="{{ $book->title }}" 
                        class="w-full max-w-[300px] rounded-2xl border-4 border-white shadow-2xl rotate-[-2deg] transition-transform hover:rotate-0 duration-500"
                    />
                </div>

                <div class="relative z-10 w-full md:w-2/3 space-y-6 text-white">
                    <h1 class="text-4xl md:text-6xl font-black leading-tight">{{ $book->title }}</h1>
                    
                    <div class="flex items-center gap-4 group cursor-default">
                        <div>
                            <p class="font-black text-xl group-hover:text-[#FFD600] transition-colors">{{ $book->author }}</p>
                            <p class="text-white/60 text-sm font-bold">Di terbitkan oleh {{ $book->publisher }}</p>
                        </div>
                    </div>

                    {{-- stok buku --}}
                    @if ($book->stock > 0)
                       <div class="flex items-center gap-2">
                        <div class="inline-flex items-center">
                            <div class="bg-[#102C62] border-[3px] border-[#102C62] px-3 py-1.5 rounded-l-xl shadow-[4px_4px_0px_0px_rgba(16,44,98,0.2)]">
                                <span class="text-white/80 text-sm font-black uppercase tracking-wide font-montserrat">Status</span>
                            </div>
                            
                            <div class="bg-white border-[3px] border-l-0 border-[#102C62] px-4 py-1.5 rounded-r-xl shadow-[4px_4px_0px_0px_rgba(16,44,98,1)] flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-[#56c722] rounded-full border-2 border-[#102C62]"></div>
                                
                                <p class="text-[#102C62] text-xs font-black uppercase font-montserrat tracking-wide">
                                    {{ $book->stock }} <span class="text-[#102C62]/50 ">Buku Tersedia</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold font-sora bg-red-500/10 border border-red-500/25 text-red-400">
                            <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse-dot"></span>
                            Stok Habis
                        </div>
                    @endif

                  

                    <div class="flex flex-wrap items-center gap-4 pt-4">
                        <button class="bg-white text-[#2D74E5] px-10 py-4 rounded-2xl font-black text-xl border-[3px] border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all active:scale-95">
                            Pinjam Buku
                        </button>

                        <a href="{{ url('/') }}" class="bg-[#102C62] text-white px-8 py-4 rounded-2xl font-black text-xl border-[3px] border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all flex items-center gap-2 group">
                            <i class="ri-arrow-left-line group-hover:-translate-x-1 transition-transform"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Deskripsi & Info -->
        <section class="max-w-7xl mx-auto px-6 lg:px-16 mt-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-7 space-y-12">
                <div class="relative pl-6 md:pl-10 border-l-8 border-amber-400 py-2">
                    <i class="ri-double-quotes-l absolute -top-10 -left-4 text-8xl text-[#102C62]/5 -z-10"></i>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <div class="p-2 bg-[#102C62] rounded-lg shadow-[3px_3px_0px_0px_rgba(45,116,229,1)]">
                            <i class="ri-book-open-fill text-[#FFD600] text-xl"></i>
                        </div>
                        <h3 class="text-sm font-black text-[#102C62] uppercase font-montserrat tracking-widest italic">Eksplorasi Cerita</h3>
                    </div>
                    
                    <div class="mt-8 text-primary/70 text-md font-bold leading-relaxed max-w-2xl">
                       {{ $book->description }}
                    </div>

                   
                </div>

                <div class="mt-10 bg-white border-[4px] border-pritext-primary rounded-[2.5rem] p-8 shadow-[10px_10px_0px_0px_rgba(16,44,98,1)] relative z-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="bg-[#4ecc00] p-2 rounded-lg border-2 border-primary shadow-[3px_3px_0px_0px_rgba(16,44,98,1)]">
                            <i class="ri-book-3-fill text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-primary border-primary font-montserrat uppercase">Informasi Buku</h3>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="flex justify-between items-center border-b-[3px] border-gray-100 pb-4 group">
                            <span class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] group-hover:text-priborder-primary transition-colors">Pengarang</span>
                            <span class="font-black text-primary border-primary text-md">{{ $book->author }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center border-b-[3px] border-gray-100 pb-4 group">
                            <span class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] group-hover:text-priborder-primary transition-colors">Tahun Terbit</span>
                            <span class="font-black ttext-primary border-primary text-md">{{ $book->publisher}}</span>
                        </div>
                        
                        <div class="flex justify-between items-center border-b-[3px] border-gray-100 pb-4 group">
                            <span class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] group-hover:text-priborder-primary transition-colors">Kategori</span>
                            <span class="font-black text-primary border-primary text-md tracking-tight">{{ $book->category->name }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center pt-2 group">
                            <span class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] group-hover:text-priborder-primary transition-colors">Stok</span>
                            <span class="font-black text-[#33cc00]">{{ $book->stock }} Tersedia</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pinjam -->
            <div class="lg:col-span-5 space-y-10">
                <div class="bg-white border-4 border-[#102C62] rounded-[3rem] overflow-hidden shadow-[12px_12px_0px_0px_rgba(16,44,98,1)]">
                    <div class="bg-[#2D74E5] p-6 border-b-4 border-[#102C62] flex items-center justify-between">
                        <h3 class="text-white font-bold text-xl uppercase tracking-wide font-montserrat">Pinjam Buku</h3>
                    </div>

                 {{-- form peminjaman --}}
          @if ($book->stock > 0)

        {{-- Alert Sukses atau Error Stok --}}
        @if(session('success'))
            <div class="mx-8 mt-4 p-4 bg-green-100 border-4 border-green-600 rounded-2xl text-green-800 font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mx-8 mt-4 p-4 bg-red-100 border-4 border-red-600 rounded-2xl text-red-800 font-bold">
                {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('book.borrow.front', $book->id) }}" method="POST" id="borrowForm" class="p-8 space-y-5">
            @csrf

            {{-- nama lengkap --}}
            <div>
                <label class="block text-[10px] font-black uppercase text-[#102C62] mb-2 tracking-widest ml-1">Nama Lengkap</label>
                <input name="nama" id="inputNama" type="text" placeholder="Nama Anda..." 
                    value="{{ old('nama') }}" 
                    class="w-full p-4 bg-gray-50 border-[3px] @error('nama')
                     border-red-500 @else
                      border-[#102C62] @enderror rounded-2xl font-bold  outline-none border-b-[6px] transition-all">
                
                @error('nama')
                    <p class="text-red-500 bg-red-100 py-3 px-2 text-[13px] font-bold mt-2 ml-1 italic tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            {{-- no whatsapp --}}
            <div>
                <label class="block text-[10px] font-black uppercase text-[#102C62] mb-2 tracking-widest ml-1">No WhatsApp</label>
                <input name="phone" type="text" placeholder="0812xxxx" 
                    value="{{ old('phone') }}" 
                    class="w-full p-4 bg-gray-50 border-[3px] @error('phone') border-red-500 @else border-[#102C62] @enderror rounded-2xl font-bold outline-none border-b-[6px] transition-all">
                
                @error('phone')
                    <p class="text-red-500 bg-red-100 py-3 px-2 text-[13px] font-bold mt-2 ml-1 italic tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            {{-- durasi pinjam --}}
            <div>
                <label class="block text-[10px] font-black uppercase text-[#102C62] mb-2 tracking-widest ml-1">Durasi Pinjam</label>
                <div class="relative">
                <select name="duration" class="w-full p-4 bg-gray-50 border-[3px] border-[#102C62] rounded-2xl font-black outline-none border-b-[6px] appearance-none cursor-pointer">
                <option value="" disabled {{ old('duration') == '' ? 'selected' : '' }}>Pilih Durasi</option>

                <option value="3">3 Hari</option>

                <option value="7">7 Hari</option>

                <option value="14">14 Hari</option>

                </select>
                    <i class="ri-arrow-down-s-line absolute right-4 top-1/2 -translate-y-1/2 text-[#102C62] text-xl pointer-events-none"></i>
                </div>
                @error('duration')
                    <p class="text-red-500 bg-red-100 py-3 px-2 text-[13px] font-bold mt-2 ml-1 italic tracking-wider">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="group w-full bg-[#FFD600] border-4 border-[#102C62] py-5 rounded-2xl shadow-[6px_6px_0px_0px_rgba(16,44,98,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                <span class="font-black text-[#102C62] uppercase flex items-center justify-center gap-3">
                        Kirim Permintaan <i class="ri-send-plane-fill group-hover:translate-x-2 transition-transform"></i>
                </span>
            </button>
        </form>
            @else
        <div class="p-8 text-center">
            <h3 class="text-xl font-bold text-[#102C62] mb-4">Maaf, buku ini sedang tidak tersedia.</h3>
            <p class="text-gray-600">Silakan cek kembali nanti atau hubungi perpustakaan untuk informasi lebih lanjut.</p>
        </div>
            @endif
                </div>
            </div>
        </section>

        {{--allert modal code --}}
        @if(session('borrow_success'))
          <div
      class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4"
    >
      <!-- Modal Card -->
      <article
        class="bg-white w-full max-w-md border-[4px] border-[#102C62] rounded-[40px] shadow-[8px_8px_0px_0px_rgba(16,44,98,1)] overflow-hidden"
      >
        <div class="p-8 text-center">
          <!-- Icon/Emoji Section -->
          <div class="text-6xl mb-4">🎉</div>

          <!-- Header -->
          <header class="mb-6">
            <h2
              class="text-2xl font-black text-[#102C62] uppercase tracking-wide"
            >
              Peminjaman Berhasil!
            </h2>
            <p
              class="text-gray-500 text-sm font-medium mt-2 leading-relaxed px-4"
            >
              Tunjukkan kode di bawah ini kepada petugas perpustakaan untuk
              mengambil buku.
            </p>
          </header>

          <!-- Booking Code Box -->
          <section
            class="bg-gray-50 border-[3px] border-dashed border-[#102C62]/30 rounded-3xl p-6 mb-8 relative"
          >
            <span
              class="absolute -translate-x-1/2 bg-white px-4 text-[10px] font-black text-[#102C62] uppercase tracking-[0.2em]"
            >
              Kode Peminjaman
            </span>
            {{-- code --}}
            <p
              class="text-2xl mt-5 md:text-3xl font-black text-[#102C62] tracking-widest break-all"
            >
              {{ session('borrow_code') }}
            </p>
          </section>

          <!-- Details List -->
          <dl class="space-y-4 mb-8 text-left border-t-2 border-gray-100 pt-6">
            {{-- nama --}}
            <div class="flex justify-between items-center">
              <dt
                class="text-xs font-bold text-gray-400 uppercase tracking-wider"
              >
                Nama
              </dt>
              <span class="text-sm font-black text-[#102C62]"> {{ session('borrow_name') }}</span>
            </div>

            {{-- judul buku --}}
            <div class="flex justify-between items-center">
              <dt
                class="text-xs font-bold text-gray-400 uppercase tracking-wider"
              >
                Buku
              </dt>
              <span class="text-sm font-black text-[#102C62]"> {{ $book->title }}</span>
            </div>
            {{-- durasi --}}
            <div class="flex justify-between items-center">
              <dt
                class="text-xs font-bold text-gray-400 uppercase tracking-wider"
              >
                Durasi
              </dt>
              <span class="text-sm font-black text-[#102C62]"> {{ session('borrow_duration') }}</span>
            </div>
            {{-- tanggal --}}
            <div class="flex justify-between items-center">
              <dt
                class="text-xs font-bold text-gray-400 uppercase tracking-wider"
              >
                Kembali Paling Lambat
              </dt>
              <span class="text-sm font-black text-red-500">{{ session('borrow_return') }}</span>
            </div>
          </dl>

          <!-- Action Button -->
          <button
            type="button"
            class="w-full cursor-pointer [#102C62] border-[3px] border-[#102C62] py-4 hover:bg-gray-100 rounded-2xl active:shadow-none active:translate-x-1 active:translate-y-1 transition-all"
          >
            <a href="{{ route('book.detail.front', $book->id) }}" class="font-black text-[#102C62] uppercase tracking-wider"
              >Mengerti, Tutup</a>
          </button>
        </div>
      </article>
    </div>

    @endif

      
   <!-- footer -->
 
    <!-- footer -->
    <div class="bg-[#FDF2F4] mt-50 h-24"></div>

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
              src="{{ asset('asset/footer.png') }}"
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
    </main>
@endsection   