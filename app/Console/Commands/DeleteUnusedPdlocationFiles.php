<?php

namespace App\Console\Commands;

use App\Models\Categorie;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteUnusedPdlocationFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paxmap:delete-pdlocation-orphans';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'remove all icons from public storage no longer referenced by a Category';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $catfiles = Categorie::pluck('file')->toArray();

        // icons are stored in the root of the disk, subdirectories such as "gallery" hold other files
        collect(Storage::disk('public')->files())
            ->reject(fn (string $file) => str_starts_with($file, '.'))
            ->reject(fn (string $file) => in_array($file, $catfiles))
            ->each(fn ($file) => Storage::disk('public')->delete($file));
    }
}
