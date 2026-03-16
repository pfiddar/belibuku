<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\BookDetail;
use App\Services\BukuAcakService;
use Illuminate\Console\Command;

class SyncBookDetail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-book-detail';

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
                $size = $book['details']['size'];
                $size = str_replace(',', '.', $size);
                $dimention = explode('x', $size);
                // $book_id = Book::where('id', $book['_id'])->first();
                $pages = (int) $book['details']['total_pages'];
                $weight = match (true) {
                    $pages < 200 => 200,
                    $pages < 400 => 350,
                    $pages >= 400 => 600,
                    default        => 300,
                };

                BookDetail::updateOrCreate(
                    [
                        'book_id' => $book['_id'],
                        'publisher' => $book['publisher'],
                        'released' => \Carbon\Carbon::parse($book['details']['published_date']),
                        'language' => "Indonesia",
                        'isbn' => $book['details']['isbn'],
                        'pages' => $pages,
                        'width' => (float) $dimention[0],
                        'height' => (float) str_replace('cm', '', $dimention[1] ?? 0),
                        'weight' => $weight
                    ]
                );
            }
            $page++;
            $this->info("Synced page {$page} of {$totalPages}");
        } while ($page <= $totalPages);
        $this->info('Sync detail buku selesai!');
    }
}
