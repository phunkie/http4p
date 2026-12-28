<?php

/*
 * This file is part of Phunkie Http4p.
 *
 * (c) Marcello Duarte <marcello.duarte@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Phunkie\Http4p\Encoder;

use InvalidArgumentException;
use Phunkie\Http4p\EntityEncoder;
use Stringable;

/**
 * Sends markup that is already rendered. It does not escape: that belongs to whatever renders it.
 *
 * @implements EntityEncoder<mixed, mixed>
 */
final class HtmlEncoder implements EntityEncoder
{
    public function encode(mixed $value): string
    {
        if (! is_string($value) && ! $value instanceof Stringable) {
            throw new InvalidArgumentException(sprintf('Expected HTML as a string or Stringable, got "%s".', get_debug_type($value)));
        }

        return (string) $value;
    }

    public function contentType(): string
    {
        return 'text/html; charset=utf-8';
    }
}
