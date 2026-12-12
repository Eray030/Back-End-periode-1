<?php

namespace App\Support;

use InvalidArgumentException;

final class Pagination
{
    public const PER_PAGE = 4;

    public static function calculatePageCount(int $totalRecords): int
    {
        if ($totalRecords < 0) {
            throw new InvalidArgumentException('Het aantal records mag niet negatief zijn.');
        }

        return (int) ceil($totalRecords / self::PER_PAGE);
    }

    public static function calculateOffset(int $page): int
    {
        if ($page < 1) {
            throw new InvalidArgumentException('Het paginanummer moet minimaal 1 zijn.');
        }

        return ($page - 1) * self::PER_PAGE;
    }
}
