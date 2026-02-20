<?php

namespace App\Repositories\Contracts;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface InvoiceRepositoryInterface extends RepositoryInterface
{
    public function getAllSortedByCreatedAt(string $direction = 'desc'): Collection;

    public function findByNumber(string $number): ?Invoice;

    public function findById(int $id): ?Invoice;
}
