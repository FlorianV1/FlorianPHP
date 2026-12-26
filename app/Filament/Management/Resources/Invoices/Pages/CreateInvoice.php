<?php

declare(strict_types=1);

namespace App\Filament\Management\Resources\Invoices\Pages;

use App\Filament\Management\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use Filament\Resources\Pages\CreateRecord;

final class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [...Invoice::billingDefaults(), ...$data];
    }

    protected function afterCreate(): void
    {
        /** @var Invoice $invoice */
        $invoice = $this->getRecord();
        $invoice->recalculateTotals();
    }
}
