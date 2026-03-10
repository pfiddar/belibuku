<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\BukuAcakService;

class BookController extends Controller
{
    protected $bukuAcak;

    public function __construct(BukuAcakService $bukuAcak) {
        $this->bukuAcak = $bukuAcak;
    }

    public function index() {
        $books = $this->bukuAcak->getBooks();
        $category = $this->bukuAcak->getCategory();
        $top_genre = collect($category['genre_statistics'])->take(10);

        return view('pages.book', compact(['books', 'category', 'top_genre']));
    }
}
