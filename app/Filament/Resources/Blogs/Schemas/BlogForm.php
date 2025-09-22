<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Prism;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                RichEditor::make('content')->required()->columnSpanFull()->afterLabel(function () {
                    return Action::make('update')
                        ->label('Update with AI')
                        ->icon(Heroicon::Sparkles)
                        ->color('primary')
                        ->schema([
                            TextInput::make('prompt')->required(),
                        ])
                        ->action(function ($record, array $data, Set $set) {
                            if (! $record || ! $record->exists()) {
                                Notification::make()->title('Error')->body('Please save the blog first before updating content.')->danger()->send();

                                return;
                            }

                            try {
                                $prompt = "Here is the current blog content:\n\n{$record->content}\n\n";
                                $prompt .= "Please update this content based on the following instruction: {$data['prompt']}\n\n";
                                $prompt .= 'Return only the updated content in rich text format. ';
                                $prompt .= 'Use paragraphs, bold tags for headings, lists, and other suitable HTML elements. ';
                                $prompt .= 'Maintain the overall structure and quality while incorporating the requested changes.';
                                $prompt .= 'Do not include the title, description, tags, or any markdown formatting. No backticks.';

                                $response = Prism::text()
                                    ->using(Provider::Gemini, 'gemini-2.0-flash')
                                    ->withPrompt($prompt)
                                    ->asText();

                                $set('content', trim($response->text));

                                Notification::make()->title('Content Updated')->body('You still need to save your changes.')->warning()->send();
                            } catch (\Exception $e) {
                                Notification::make()->title('Update Failed')->body('There was an error updating the content. Please try again.')->danger()->send();
                                dd($e);
                                logger()->error('Blog content update failed', [$e]);
                            }
                        });
                }),
                FileUpload::make('image')->image()->imageEditor()->imageCropAspectRatio('16:9')->columnSpanFull(),
            ]);
    }
}
