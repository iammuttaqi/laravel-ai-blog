<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                RichEditor::make('content')->required()->columnSpanFull(),
                FileUpload::make('image')->image()->imageEditor()->imageCropAspectRatio('16:9')->columnSpanFull(),
            ]);
    }
}
