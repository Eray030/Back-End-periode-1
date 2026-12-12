<?php

namespace App\Repositories;

use App\Support\Pagination;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOStatement;
use RuntimeException;

class AllergenenOverzichtRepository
{
    public function paginate(?int $allergeenId): LengthAwarePaginator
    {
        $pdo = DB::connection()->getPdo();

        $countStatement = $pdo->prepare(
            'SELECT COUNT(*)
             FROM ProductPerAllergeen
             WHERE IsActief = 1
               AND (:allergen_filter_null IS NULL OR AllergeenId = :allergeen_id)'
        );
        $this->bindNullableInteger($countStatement, ':allergen_filter_null', $allergeenId);
        $this->bindNullableInteger($countStatement, ':allergeen_id', $allergeenId);
        $countStatement->execute();
        $total = (int) $countStatement->fetchColumn();

        $lastPage = max(1, Pagination::calculatePageCount($total));
        $page = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);
        $perPage = Pagination::PER_PAGE;
        $offset = Pagination::calculateOffset($page);

        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $statement = $pdo->prepare('CALL sp_overzicht_allergenen(:allergeen_id, :limit, :offset)');
            $this->bindNullableInteger($statement, ':allergeen_id', $allergeenId);
            $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
            $statement->execute();
            $rows = $statement->fetchAll(PDO::FETCH_OBJ);
            $statement->closeCursor();
        } elseif ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $statement = $pdo->prepare(
                'SELECT ProductPerAllergeen.ProductId,
                        ProductPerAllergeen.AllergeenId,
                        Product.Naam AS product_name,
                        Allergeen.Naam AS allergen_name,
                        Allergeen.Omschrijving AS allergen_description,
                        Magazijn.AantalAanwezig AS stock_count
                 FROM ProductPerAllergeen
                 INNER JOIN Product ON Product.Id = ProductPerAllergeen.ProductId
                 INNER JOIN Allergeen ON Allergeen.Id = ProductPerAllergeen.AllergeenId
                 LEFT JOIN Magazijn ON Magazijn.ProductId = Product.Id
                 WHERE ProductPerAllergeen.IsActief = 1
                   AND (:allergen_filter_null IS NULL OR ProductPerAllergeen.AllergeenId = :allergeen_id)
                 ORDER BY Product.Id, ProductPerAllergeen.Id
                 LIMIT :limit OFFSET :offset'
            );
            $this->bindNullableInteger($statement, ':allergen_filter_null', $allergeenId);
            $this->bindNullableInteger($statement, ':allergeen_id', $allergeenId);
            $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
            $statement->execute();
            $rows = $statement->fetchAll(PDO::FETCH_OBJ);
        } else {
            throw new RuntimeException('De allergenenlijst ondersteunt alleen SQLite en MySQL.');
        }

        return new LengthAwarePaginator(
            $rows,
            $total,
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => request()->query(),
            ],
        );
    }

    private function bindNullableInteger(PDOStatement $statement, string $parameter, ?int $value): void
    {
        $statement->bindValue(
            $parameter,
            $value,
            $value === null ? PDO::PARAM_NULL : PDO::PARAM_INT,
        );
    }
}
