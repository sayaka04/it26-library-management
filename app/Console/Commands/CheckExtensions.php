<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckExtensions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'extensions:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check enabled PHP extensions';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $extensions = get_loaded_extensions();

        if (in_array('gd', $extensions)) {
            $this->info('GD extension is enabled.');
        } else {
            $this->error('GD extension is not enabled.');
        }

        return 0;
    }
}
