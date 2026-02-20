<?php

namespace App\Services\Contracts;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

interface InvoiceServiceInterface
{
    public function getAllInvoices(): Collection;

    public function getInvoiceById(int $id): Invoice;

    public function createInvoice(array $data): Invoice;

    public function updateInvoice(int $id, array $data): Invoice;

    public function validateAmounts(array $data): void;

    public function validateDates(array $data): void;
}
