<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $netAmount = $this->faker->randomFloat(2, 100, 10000);
        $vatAmount = $netAmount * 0.2;
        $grossAmount = $netAmount + $vatAmount;
        $issueDate = $this->faker->dateTimeBetween('-1 year', 'now');
        $dueDate = $this->faker->dateTimeBetween($issueDate, '+1 month');

        return [
            'number' => 'INV-' . $this->faker->unique()->numerify('######'),
            'supplier_name' => $this->faker->company(),
            'supplier_tax_id' => $this->faker->numerify('##########'),
            'net_amount' => $netAmount,
            'vat_amount' => $vatAmount,
            'gross_amount' => $grossAmount,
            'currency' => 'UAH',
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
        ];
    }
}
