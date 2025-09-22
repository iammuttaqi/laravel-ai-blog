<?php

namespace App\Jobs;

use App\Models\Blog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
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
        try {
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
                'image' => $this->generateImage($title, $categories, $tags),
            ]);
        } catch (\Throwable $th) {
            dd($th);
            throw $th;
        }
    }

    private function generateImage(string $title, string $categories, string $tags): ?string
    {
        try {
            $image_prompt = "Generate a professional blog featured image for: '{$title}'";

            if (! empty($categories)) {
                $image_prompt .= " related to {$categories}";
            }

            if (! empty($tags)) {
                $image_prompt .= " incorporating themes of {$tags}";
            }

            $image_prompt .= '. Style: modern, clean, professional, suitable for a blog header, high quality, visually appealing, 16:9 aspect ratio, landscape orientation';

            $response = Prism::image()
                ->using(Provider::Gemini, 'gemini-2.0-flash-preview-image-generation')
                ->withPrompt($image_prompt)
                ->generate();

            $filename = date('Y-m-d-H-i-s').'-'.uniqid().'.png';

            Storage::put($filename, base64_decode($response->firstImage()->base64));

            return $filename;
        } catch (\Exception $e) {
            logger()->error(__METHOD__, [$e]);

            return null;
        }
    }
}
