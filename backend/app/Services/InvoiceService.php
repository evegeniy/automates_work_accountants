<?php

namespace App\Services;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Services\Contracts\InvoiceServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class InvoiceService implements InvoiceServiceInterface
{
    public function __construct(
        private InvoiceRepositoryInterface $repository
    ) {
    }

    public function getAllInvoices(): Collection
    {
        return $this->repository->getAllSortedByCreatedAt('desc');
    }

    public function getInvoiceById(int $id): Invoice
    {
        $invoice = $this->repository->findById($id);
        
        if (!$invoice) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                "Invoice with ID {$id} not found"
            );
        }

        return $invoice;
    }

    public function createInvoice(array $data): Invoice
    {
        $this->validateAmounts($data);
        $this->validateDates($data);

        return $this->repository->create($data);
    }

    public function updateInvoice(int $id, array $data): Invoice
    {
        $invoice = $this->getInvoiceById($id);

        if (!$invoice->canBeUpdated()) {
            throw ValidationException::withMessages([
                'status' => ['Invoice can only be updated when status is pending'],
            ]);
        }

        $this->validateAmounts($data);
        $this->validateDates($data);

        $this->repository->update($id, $data);

        return $this->getInvoiceById($id);
    }

    public function validateAmounts(array $data): void
    {
        $netAmount = $data['net_amount'] ?? 0;
        $vatAmount = $data['vat_amount'] ?? 0;
        $grossAmount = $data['gross_amount'] ?? 0;

        $expectedGross = $netAmount + $vatAmount;

        if (abs($grossAmount - $expectedGross) > 0.01) {
            throw ValidationException::withMessages([
                'gross_amount' => [
                    "Gross amount must equal net_amount + vat_amount. Expected: {$expectedGross}, got: {$grossAmount}"
                ],
            ]);
        }
    }

    public function validateDates(array $data): void
    {
        if (isset($data['issue_date']) && isset($data['due_date'])) {
            $issueDate = \Carbon\Carbon::parse($data['issue_date']);
            $dueDate = \Carbon\Carbon::parse($data['due_date']);

            if ($dueDate->lt($issueDate)) {
                throw ValidationException::withMessages([
                    'due_date' => ['Due date must be greater than or equal to issue date'],
                ]);
            }
        }
    }
}
