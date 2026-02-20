<?php

namespace Tests\Unit;

use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InvoiceServiceTest extends TestCase
{
    use RefreshDatabase;

    private InvoiceService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $repository = new InvoiceRepository(new Invoice());
        $this->service = new InvoiceService($repository);
    }

    public function test_validate_amounts_throws_exception_when_gross_does_not_match(): void
    {
        $this->expectException(ValidationException::class);

        $data = [
            'net_amount' => 1000.00,
            'vat_amount' => 200.00,
            'gross_amount' => 1500.00, // Should be 1200.00
        ];

        $this->service->validateAmounts($data);
    }

    public function test_validate_dates_throws_exception_when_due_date_before_issue_date(): void
    {
        $this->expectException(ValidationException::class);

        $data = [
            'issue_date' => '2024-01-31',
            'due_date' => '2024-01-01', // Before issue date
        ];

        $this->service->validateDates($data);
    }
}
