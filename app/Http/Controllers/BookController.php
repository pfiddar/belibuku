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

    public function index(Request $request) {
        $page = $request->query('page', 1);
        $response = $this->bukuAcak->getBooks($page);
        // dd($response);

        $books = $response['books'];
        // dd($books);
        $category = $this->bukuAcak->getCategory();
        $top_genre = collect($category['genre_statistics'])->take(10);

        $pagination = $response['pagination'];

        return view('pages.book', compact(['books', 'category', 'top_genre', 'pagination']));
    }
}
