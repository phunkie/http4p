<?php

/*
 * This file is part of Phunkie Http4p.
 *
 * (c) Marcello Duarte <marcello.duarte@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Phunkie\Http4p\Encoder\HtmlEncoder;
use Phunkie\Http4p\Method;

use function Phunkie\Http4p\Functions\decode;
use function Phunkie\Http4p\Functions\decoding\form;
use function Phunkie\Http4p\Functions\Request;
use function Phunkie\Http4p\Functions\response\Ok;
use function Phunkie\Http4p\Functions\response\SeeOther;
use function Phunkie\Http4p\Functions\response\UnprocessableEntity;

class HtmlFormsTest extends TestCase
{
    public function test_it_decodes_a_submitted_form()
    {
        $request = Request(Method::POST, '/books', null, 'title=Caf%C3%A9+%26+co&tags%5B%5D=a&tags%5B%5D=b&blank=');

        $this->assertSame(
            ['title' => 'Café & co', 'tags' => ['a', 'b'], 'blank' => ''],
            decode($request, form())->unsafeRun(),
        );
    }

    public function test_it_decodes_an_empty_form()
    {
        $this->assertSame([], decode(Request(Method::POST, '/books'), form())->unsafeRun());
    }

    public function test_it_answers_with_html()
    {
        $response = Ok('<h1>Books</h1>', new HtmlEncoder())->unsafeRun();

        $this->assertSame('text/html; charset=utf-8', $response->headers->get('content-type'));
        $this->assertSame(['<h1>Books</h1>'], $response->body->toArray());
    }

    public function test_it_answers_with_html_under_any_status()
    {
        $response = UnprocessableEntity('<p>Title is missing.</p>', new HtmlEncoder())->unsafeRun();

        $this->assertSame(422, $response->status->code);
        $this->assertSame('text/html; charset=utf-8', $response->headers->get('content-type'));
    }

    public function test_it_refuses_to_encode_a_value_that_is_not_text()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected HTML as a string or Stringable, got "array".');

        (new HtmlEncoder())->encode(['title' => 'Books']);
    }

    public function test_it_redirects_after_a_post()
    {
        $response = SeeOther('/books/1')->unsafeRun();

        $this->assertSame(303, $response->status->code);
        $this->assertSame('/books/1', $response->headers->get('location'));
        $this->assertSame([''], $response->body->toArray());
    }
}
