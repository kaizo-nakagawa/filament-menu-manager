<?php

namespace KaizoNakagawa\FilamentMenuManager\Commands;

use Illuminate\Console\Command;

class FilamentMenuManagerCommand extends Command
{
    public $signature = 'filament-menu-manager';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
