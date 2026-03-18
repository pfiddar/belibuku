<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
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
        $apiSuccess = true;
        
        try {
            // Query ke API
            $response = $this->bukuAcak->getBooks(
                $request->query('page', 1), 
                $request->query('genre', null),
                $hasLocalFilters
            );
            $books = collect($response['books']);
            $pagination = $response['pagination'];

            // Looping view category
        $category = $this->bukuAcak->getCategory();
        $top_genre = collect($category['genre_statistics'])->take(10);
        } catch (\Exception $e) {
            $apiSuccess = false;
            $dbBooks = Book::with('category')->paginate(20);
            $books = $dbBooks->map(fn($book) =>[
                '_id' => $book->id,
                'title' => $book->name,
                'author' => ['name' => $book->writer],
                'category' => ['name' => $book->category?->category],
                'cover_image' => $book->cover,
                'price' => $book->price,
            ]);
            $pagination = [
                'currentPage' => $dbBooks->currentPage(),
                'totalPages' => $dbBooks->lastPage(),
                'totalItems' => $dbBooks->total(),
                'itemsPerPage' => 20,
                'hasNextPage' => $dbBooks->hasMorePages(),
                'hasPrevPage' => $dbBooks->currentPage() > 1,
            ];

            // Looping view category
            $top_genre = Category::take(10)->get();
        }

        if ($apiSuccess) {
            $books = $this->filterByPrice($books, $request); // filter by price
            $books = $this->filterByAuthor($books, $request);
        }
        $books = $this->mapDiscount($books); // view discount
        
        // Paginasi manual jika ada lokal filter
        if ($apiSuccess && $hasLocalFilters) {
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
            $paginatedBooks = $books;
        }
        
        // Looping view dropdown nama author
        $authors = collect($books)->pluck('author.name')->unique()->sort()->values(); // view author's name

        return view('pages.book', compact([
            'paginatedBooks', 'category', 'top_genre', 'pagination', 'authors',
        ]));
    }

    // Private method for filter and view in book's page
    private function filterByPrice($books, $request) {
        return collect($books)->filter(function($book) use ($request) {
            $price = (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']);
            if ($request->min_price && $price < (int)$request->min_price) return false;
            if ($request->max_price && $price > (int)$request->max_price) return false;
            return true;
        })->values();
    }

    private function mapDiscount($books) {
        $discounts = Discount::whereIn('book_id', collect($books)->pluck('_id')->toArray())
        ->get()->keyBy('book_id');

        return collect($books)->map(function($book) use ($discounts) {
            $book['discount'] = $discounts->get($book['_id']);

            // Check price is from API or DB
            if (isset($book['details']['price'])) {
                $book['details']['price'] = (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']); // Convert price into int type
            }
            return $book;
        });
    }

    private function filterByAuthor($books, $request) {
        $authorFilter = $request->query('author');
        if (!$authorFilter) return $books;

        return $books->filter(fn($book) => $book['author']['name'] == $authorFilter)->values();
    }
    // End 

    public function show($id) {
        $detail = $this->bukuAcak->getBookById($id);

        return view('pages.book-detail', compact('detail'));
    }
}
