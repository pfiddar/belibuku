<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\BukuAcakService;

class BookController extends Controller
{
    protected $bukuAcak;

    public function __construct(BukuAcakService $bukuAcak) {
        $this->bukuAcak = $bukuAcak;
    }

    public function index(Request $request) {
        // Default query ke API
        $page = $request->query('page', 1);
        $authorFilter = $request->query('author', null);
        
        // Response API
        $response = $this->bukuAcak->getBooks($page, $authorFilter);
        
        $books = $response['books'];
        $pagination = $response['pagination'];
        
        // Looping dropdown nama author
        $authors = collect($books)->pluck('author.name')->unique()->sort()->values();
        
        // Ambil id buku dari api
        $apiIds = collect($books)->pluck('_id')->toArray();
        // Ambil data diskon buku dari DB
        $discounts = Discount::whereIn('product_id', $apiIds)->get()->keyBy('product_id');
        // Mapping diskon tiap buku
        $books = collect($books)->map(function($book) use ($discounts) {
            $book['discount'] = $discounts->get($book['_id']);
            $book['details']['price'] = (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']); // Convert price ke int
            return $book;
        });

        $category = $this->bukuAcak->getCategory();
        // Looping kategori
        $top_genre = collect($category['genre_statistics'])->take(10);

        return view('pages.book', compact([
            'books', 'category', 'top_genre', 'pagination', 'authors', 'authorFilter'
        ]));
    }
}
