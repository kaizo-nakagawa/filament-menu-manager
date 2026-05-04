<?php

namespace KaizoNakagawa\FilamentMenuManager\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \KaizoNakagawa\FilamentMenuManager\FilamentMenuManager
 */
class FilamentMenuManager extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \KaizoNakagawa\FilamentMenuManager\FilamentMenuManager::class;
    }
}
