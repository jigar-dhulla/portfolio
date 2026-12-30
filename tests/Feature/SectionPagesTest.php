<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SectionPagesTest extends TestCase
{
    /** @return array<string, array{string, string, string}> */
    public static function pages(): array
    {
        return [
            'about' => ['about', 'About me', 'I was born and raised in Mumbai'],
            'experience' => ['experience', 'Experience', 'Engineering Manager'],
            'projects' => ['projects', 'Projects', 'YaarPool'],
            'open source' => ['open-source', 'Open source', 'laravel-http-to-curl'],
            'talks' => ['talks', 'Talks', 'Laracon India'],
            'contact' => ['contact', 'Get in touch', 'Send message'],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_section_has_a_page_of_its_own(string $page, string $heading, string $content): void
    {
        $response = $this->get('/'.$page);

        $response->assertOk();
        $response->assertSee('<h1 class="section__title">'.$heading.'</h1>', false);
        $response->assertSee($content);
        $response->assertSee('- Jigar Dhulla</title>', false);
    }

    public function test_the_navigation_marks_the_page_the_visitor_is_on(): void
    {
        foreach (array_column(self::pages(), 0) as $page) {
            $content = $this->get(route($page))->getContent();

            $this->assertSame(1, substr_count($content, 'aria-current="page"'));
            $this->assertMatchesRegularExpression(
                '/href="'.preg_quote(route($page), '/').'"[^>]*aria-current="page"/',
                $content,
            );
        }
    }
}
