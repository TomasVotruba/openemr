<?php

/* Copyright © 2010 by Andrew Moore */
/* Licensing information appears at the end of this file. */
namespace OpenEMR\Tests\Unit;

use NumberToText;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NumberToTextTest extends TestCase
{
    #[DataProvider('cases')]
    public function testConvert($numeral, $text): void
    {
        $ntt = new NumberToText($numeral);
        $this->assertEquals($text, $ntt->convert(), "'$numeral' converts to '$text'");
    }
    /** @codeCoverageIgnore Data providers run before coverage instrumentation starts. */
    public static function cases(): \Iterator
    {
        yield [ 0,     'zero'];
        yield [ 1,     'one'];
        yield [ 14000, 'fourteen thousand'];
        yield [ 9,     'nine'];
        yield [ 99,    'ninety-nine'];
        yield [ 100,   'one hundred'];
        yield [ 1000,  'one thousand'];
        yield [ 1111,  'one thousand one hundred eleven'];
    }
}
/*
This file is free software: you can redistribute it and/or modify it under the
terms of the GNU General Public License as publish by the Free Software
Foundation.
This file is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE.  See the GNU General Public License for more details.
You should have received a copy of the GNU General Public Licence along with
this file.  If not see <http://www.gnu.org/licenses/>.
*/
