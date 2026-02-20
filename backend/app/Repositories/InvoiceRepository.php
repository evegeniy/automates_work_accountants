<?php

namespace App\Repositories;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function getAllSortedByCreatedAt(string $direction = 'desc'): Collection
    {
        return $this->model->orderBy('created_at', $direction)->get();
    }

    public function findByNumber(string $number): ?Invoice
    {
        return $this->model->where('number', $number)->first();
    }

    public function findById(int $id): ?Invoice
    {
        return $this->model->find($id);
    }
}
