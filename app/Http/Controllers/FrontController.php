<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Borrowing;

use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        //get data buku terbaru untuk ditampilkan di halaman depan
        $books = Book::latest()->take(5)->get(); // ambil 6 buku terbaru

        return view('welcome',compact('books')); // kirim data buku ke view welcome
    }
 public function allBooks()
{
    $books = Book::all();

    return view('front.all-book', compact('books'));
}
public function detail($id)
{
    $book = Book::findOrFail($id); // ambil data buku berdasarkan id

    return view('front.detail', compact('book')); // kirim data buku ke view details
}

// Create data peminjama
public function borrow($id, Request $request)
{
    //  Validasi input dari form
    $request->validate([
        'nama' => 'required|string|max:255|min:3',
        'phone' => 'required|string|max:20|min:10',
        'duration' => 'required|integer|in:3,7,14',
    ], [
        // Pesan error kustom biar lebih enak dibaca user
        'nama.required' => 'Nama lengkapnya diisi dulu ya.',
        'nama.min' => 'Nama minimal 3 huruf ya.',
        'phone.required' => 'Nomor WhatsApp jangan dikosongin.',
        'phone.min' => 'Nomor WhatsApp kayaknya kurang lengkap deh.',
        'duration.required' => 'Pilih durasi pinjamnya dulu.',
    ]);

    // 2. Cek stok buku sebelum memproses
    $book = Book::findOrFail($id);
    if ($book->stock <= 0) {
        return redirect()->back()->with('error', 'Maaf, stok buku ini lagi kosong!');
    }

    // 3. Olah data tambahan
    $duration = (int) $request->input('duration');
    $borrowDate = now(); // Tanggal pinjam saat ini
    $returnDate = now()->addDays($duration); // Hitung tanggal kembali
    $code = strtoupper(uniqid('BRW-')); // Generate kode unik

    // 4. Simpan data peminjaman ke database
    Borrowing::create([
        'book_id' => $id,
        'name' => $request->input('nama'),
        'phone' => $request->input('phone'),
        'duration' => $duration,
        'borrow_date' => $borrowDate,
        'return_date' => $returnDate,
        'code' => $code,
        'status' => 'pending',
    ]);

    // 5. Kurangi stok buku
    $book->decrement('stock');

   return redirect()->route('book.detail.front', $book->id)->with([
        'borrow_success' => true,
        'borrow_code' => $code,
        'borrow_name' => $request->input('nama'),
        'borrow_duration' => $duration,
        'borrow_return' => $returnDate->translatedFormat('d F Y'),
        
   
    ]);
  } 
}