<?php

namespace Yurba\Cmf\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Yurba\Cmf\Support\Csv;

class CsvTest extends TestCase
{
    public function test_formula_cells_round_trip(): void
    {
        foreach (['=1+1', '+A1','-x', '@SUM(A1)', "'=already", "\tTab"] as $value) {
            $safe = Csv::safeCell($value);

            $this->assertStringStartsWith("'", $safe, $value);
            $this->assertSame($value, Csv::unsafeCell($safe));
        }
    }

    public function test_plain_cells_are_untouched(): void
    {
        foreach (['text', '-5', '3.14', "it's", ''] as $value) {
            $this->assertSame($value, Csv::safeCell($value));
            $this->assertSame($value, Csv::unsafeCell($value));
        }
    }

    public function test_read_skips_bom_and_blank_lines(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($path, "\xEF\xBB\xBFid, title\n\n1,\"Hello, world\"\n");

        [$header, $rows] = Csv::read($path);
        unlink($path);

        $this->assertSame(['id', 'title'], $header);
        $this->assertSame([['id' => '1', 'title' => 'Hello, world']], $rows);
    }
}
