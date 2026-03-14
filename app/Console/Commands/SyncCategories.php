<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Services\BukuAcakService;
use Illuminate\Console\Command;

class SyncCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-categories';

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
        $response = $service->getCategory();

        foreach ($response['genre_statistics'] as $genre) {
            Category::updateOrCreate(
                ['category' => $genre['genre']],
            );
        }

        $this->info('Sync kategori selesai!');
    }
}
