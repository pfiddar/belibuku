<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Category;
use App\Services\BukuAcakService;
use Illuminate\Console\Command;

class SyncBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-books';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new BukuAcakService();
        $page = 1;
        $totalPages = 137;

        do {
            $response = $service->getBooks($page);
            $totalPages = $response['pagination']['totalPages'];

            foreach ($response['books'] as $book) {
                $categoryName = $book['category']['name'] ?? 'Other';
                $category = Category::where('category', $categoryName)->first();

                Book::updateOrCreate(
                    ['id' => $book['_id']],
                    [
                        'name' => $book['title'],
                        'writer' => $book['author']['name'],
                        'description' => $book['summary'],
                        'price' => (int) str_replace(['Rp ', ',', '.'], '', $book['details']['price']),
                        'cover' => $book['cover_image'],
                        'stok' => rand(10, 100),
                        'type' => 'book',
                        'category_id' => $category?->id,
                    ]
                );
            }
            $page++;
            $this->info("Synced page {$page} of {$totalPages}");
        } while ($page <= $totalPages);
        $this->info('Sync buku selesai!');
    }
}
