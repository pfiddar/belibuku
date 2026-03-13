<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BukuAcakService
{
    protected $baseUrl = 'bukuacak-9bdcb4ef2605.herokuapp.com/api/v1';

    public function getBooks($page = 1, $genre = null, $forFilter = false) {
        $params = ['page' => $page];

        if ($forFilter) {
            $params['limit'] = 500;
        }

        if ($genre) {
            $params['genre'] = $genre;
        }

        return Http::get("{$this->baseUrl}/book", $params)->json();
    }

    public function getBookById($id) {
        return Http::get("{$this->baseUrl}/book/{$id}")->json();
    }

    public function getCategory() {
        return Http::get("{$this->baseUrl}/stats/genre")->json();
    }
}