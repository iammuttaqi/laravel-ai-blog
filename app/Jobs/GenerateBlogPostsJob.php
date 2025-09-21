<?php

namespace App\Jobs;

use App\Models\Blog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Prism;

class GenerateBlogPostsJob
// class GenerateBlogPostsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $related_topics = ['Sustainable Living', 'Eco-Friendly Home Tips', 'Zero-Waste Lifestyle', 'The Benefits of Composting', 'Reducing Your Carbon Footprint'];
        $topics_string = implode("', '", $related_topics);

        $prompt = "Write a comprehensive blog post that covers the following related topics: '{$topics_string}'. The very first line must be the title for the entire blog post. The rest that follows should be the content of the blog post, formatted in rich text. Use paragraphs, bold tags for headings for each topic, lists, and other suitable HTML elements to structure the content. Do not include markdown like '##' or anything other than the title on the first line.";

        $response = Prism::text()
            ->using(Provider::Gemini, 'gemini-2.0-flash')
            ->withPrompt($prompt)
            ->asText();

        $lines = explode("\n", trim($response->text), 2);
        $title = $lines[0] ?? 'A Guide to Sustainable Living';
        $content = $lines[1] ?? '<p>No content was generated.</p>';

        Blog::create([
            'title' => trim($title),
            'content' => trim($content),
        ]);
    }
}
