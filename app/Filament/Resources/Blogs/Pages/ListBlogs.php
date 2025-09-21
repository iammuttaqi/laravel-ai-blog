<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListBlogs extends ListRecords
{
    protected static string $resource = BlogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
            Action::make('generate')->label('Generate a Blog Post')->color('success')->icon(Heroicon::OutlinedRocketLaunch)->requiresConfirmation()
                ->schema([
                    TextInput::make('title')->required()->maxLength(255),
                    TagsInput::make('categories')->splitKeys([','])->required(),
                    TagsInput::make('tags')->splitKeys([',']),
                ])
                ->action(function (array $data = []) {
                    \App\Jobs\GenerateBlogPostsJob::dispatchSync($data);

                    Notification::make()->title('Blog post generation started')->body('The blog post generation process has been started. You will be notified once it is complete.')->success()->send();
                }),
        ];
    }
}
