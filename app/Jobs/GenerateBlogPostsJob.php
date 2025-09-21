<?php

namespace App\Jobs;

use App\Models\Blog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Prism;

class GenerateBlogPostsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $data = [])
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $title = $this->data['title'] ?? '';
        $categories = implode("', '", $this->data['categories'] ?? []);
        $tags = implode("', '", $this->data['tags'] ?? []);

        $prompt = 'Write a comprehensive blog post';

        if (! empty($title)) {
            $prompt .= " with the title: '{$title}'";
        }

        if (! empty($categories)) {
            $prompt .= " that covers the following categories: '{$categories}'";
        }

        if (! empty($tags)) {
            $prompt .= " and incorporates these relevant tags: '{$tags}'";
        }

        $prompt .= '. Write only the content of the blog post, formatted in rich text. '.
                   'Use paragraphs, bold tags for headings, lists, and other suitable HTML elements to structure the content. '.
                   'Make sure the content is engaging, informative, and well-organized. '.
                   'Do not include the title, description, tags, or any markdown formatting.';

        $response = Prism::text()
            ->using(Provider::Gemini, 'gemini-2.0-flash')
            ->withPrompt($prompt)
            ->asText();

        Blog::create([
            'title' => $this->data['title'] ?? 'Untitled Blog Post',
            'content' => trim($response->text),
        ]);
    }
}
