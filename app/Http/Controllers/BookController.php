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
        $hasLocalFilters = $request->has('author') || $request->has('min_price') || $request->has('max_price');
        
        // Query ke API
        $response = $this->bukuAcak->getBooks(
            $request->query('page', 1), 
            $request->query('genre', null),
            $hasLocalFilters
        );
        
        $books = $this->filterByPrice($response['books'], $request); // filter by price
        $books = $this->filterByAuthor($books, $request);
        $books = $this->mapDiscount($books); // view discount
        // $books = $this->filterByGenre($books, $request->query('genre')); // filter by genre
        
        // Paginasi manual jika ada lokal filter
        if ($hasLocalFilters) {
            $perPage = 20;
            $currentPage = $request->query('page', 1);
            $paginatedBooks = $books->slice(($currentPage - 1) * $perPage, $perPage)->values();
            $pagination = [
                'currentPage' => (int)$currentPage,
                'totalPages' => ceil($books->count() / $perPage),
                'totalItems' => $books->count(),
                'itemsPerPage' => $perPage,
                'hasNextPage' => $currentPage < ceil($books->count() / $perPage),
                'hasPrevPage' => $currentPage > 1,
            ];
        } else {
            $pagination = $response['pagination'];
            $paginatedBooks = $books;
        }
        
        // Looping view dropdown nama author
        $authors = collect($books)->pluck('author.name')->unique()->sort()->values(); // view author's name
        // $publisher = collect($books)->pluck('publisher')->u

        // Looping view kategori
        $category = $this->bukuAcak->getCategory();
        $top_genre = collect($category['genre_statistics'])->take(10);

        return view('pages.book', compact([
            'paginatedBooks', 'category', 'top_genre', 'pagination', 'authors',
        ]));
    }

    private function filterByPrice($books, $request) {
        return collect($books)->filter(function($book) use ($request) {
            $price = (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']);
            if ($request->min_price && $price < (int)$request->min_price) return false;
            if ($request->max_price && $price > (int)$request->max_price) return false;
            return true;
        })->values();
    }

    private function mapDiscount($books) {
        $discounts = Discount::whereIn('product_id', collect($books)->pluck('_id')->toArray())
        ->get()->keyBy('product_id');

        return collect($books)->map(function($book) use ($discounts) {
            $book['discount'] = $discounts->get($book['_id']);
            $book['details']['price'] = (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']); // Convert price ke int
            return $book;
        });
    }

    private function filterByAuthor($books, $request) {
        $authorFilter = $request->query('author');
        if (!$authorFilter) return $books;

        return $books->filter(fn($book) => $book['author']['name'] == $authorFilter)->values();
    }
}
