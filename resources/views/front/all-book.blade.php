@extends('front.base')

@section('content')
    <main
      class="bg-[#FDF2F4] min-h-screen font-plus-jakarta-sans pb-24 relative overflow-hidden"
    >

    <header class="pt-30 pb-12 px-6 text-center max-w-5xl mx-auto space-y-4">
       
        <h1 class="text-5xl md:text-7xl font-black text-[#102C62] leading-tight">
          Eksplorasi <span class="text-[#2D74E5] italic">Koleksi</span> <br />
          Tanpa Batas
        </h1>
        <p class="text-[#102C62]/60 font-bold text-lg max-w-2xl mx-auto">
          Temukan ribuan judul buku dari berbagai genre yang siap menemani
          perjalanan belajarmu di BookSpace.
        </p>
      
    </header>


    <div class="max-w-7xl mx-auto bg-[#FDF2F4] px-6 grid grid-cols-1 md:grid-cols-4 gap-y-12 gap-x-8 pb-20">
        
        @forelse($books as $book)
            <article class="relative group w-full">
                <div class="cursor-pointer bg-white border-[4px] border-[#102C62] rounded-[2.5rem] p-7 mb-6 shadow-[12px_12px_0px_0px_rgba(16,44,98,1)] transition-all duration-500 hover:shadow-none hover:translate-x-2 hover:translate-y-2">
                    <div class="relative aspect-[3/4] mb-8 [perspective:2000px]">
                        <div class="absolute inset-0 bg-[#F9F9F9] border-[4px] border-[#102C62] rounded-r-[1.5rem] p-6 flex flex-col justify-center shadow-[inset_12px_0px_20px_-10px_rgba(0,0,0,0.2)]">
                            <h4 class="text-[#102C62] font-black text-xl mb-2">Tentang Buku</h4>
                            <p class="text-[#102C62]/80 font-bold text-xs leading-relaxed line-clamp-6">{{ $book->description }}</p>
                        </div>

                        <div class="absolute inset-0 bg-white border-[4px] border-[#102C62] rounded-r-[1.5rem] rounded-l-md overflow-hidden origin-left transition-transform duration-700 ease-in-out z-20 group-hover:rotate-y-[-115deg] shadow-[inset_20px_0px_30px_-10px_rgba(0,0,0,0.4)]">
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" class="w-full h-full object-cover" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-[#2D74E5] font-black uppercase text-xs tracking-widest">
                            <div class="w-2 h-2 rounded-full bg-current"></div>
                            <span>{{ $book->category->name }}</span>
                        </div>
                        <h2 class="text-[#102C62] font-black text-2xl leading-tight group-hover:text-[#2D74E5] transition-colors">{{ $book->title }}</h2>
                        <p class="text-[#102C62]/50 font-bold text-base">{{ $book->author }}</p>
                    </div>
                </div>

                <a href="{{ route('book.detail.front', $book->id) }}" class="block w-full text-center bg-[#FFD600] text-[#102C62] border-[4px] border-[#102C62] py-4 rounded-[1.5rem] font-black text-sm uppercase shadow-[8px_8px_0px_0px_rgba(16,44,98,1)] transition-all duration-200 hover:shadow-none hover:translate-x-[8px] hover:translate-y-[8px] active:scale-95">
                   lihat detail
                </a>
            </article>
        @empty
            <div class="col-span-4 text-center">
                <h1 class="text-3xl font-black text-[#102C62]">Buku belum tersedia</h1>
            </div>
            </main>
        @endforelse

    </div> 

@endsection