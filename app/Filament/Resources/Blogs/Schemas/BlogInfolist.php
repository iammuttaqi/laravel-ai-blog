<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BlogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('image')->placeholder('-')->columnSpanFull()->hiddenLabel()->imageHeight('auto'),
                TextEntry::make('content')->markdown()->columnSpanFull()->hiddenLabel(),
            ]);
    }
}
