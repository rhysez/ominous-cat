<?php

namespace App\Twig;

use League\CommonMark\CommonMarkConverter;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class MarkdownExtension extends AbstractExtension
{
    private CommonMarkConverter $converter;

    public function __construct()
    {
        $this->converter = new CommonMarkConverter([
            'html_input' => 'strip',        // drop raw HTML from the source
            'allow_unsafe_links' => false,  // block javascript: etc.
        ]);
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('markdown', $this->convert(...), ['is_safe' => ['html']]),
        ];
    }

    public function convert(string $markdown): string
    {
        return $this->converter->convert($markdown)->getContent();
    }
}
