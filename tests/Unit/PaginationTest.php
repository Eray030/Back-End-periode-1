<?php

namespace Tests\Unit;

use App\Support\Pagination;
use PHPUnit\Framework\TestCase;

final class PaginationTest extends TestCase
{
    public function test_thirteen_records_need_four_pages(): void
    {
        $this->assertSame(4, Pagination::calculatePageCount(13));
    }

    public function test_exactly_four_records_need_one_page(): void
    {
        $this->assertSame(1, Pagination::calculatePageCount(4));
    }
}
