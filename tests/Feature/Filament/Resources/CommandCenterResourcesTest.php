<?php

declare(strict_types=1);

use App\Enums\InvoiceStatus;
use App\Enums\VatRegime;
use App\Filament\Management\Resources\Clients\Pages\CreateClient;
use App\Filament\Management\Resources\Clients\Pages\EditClient;
use App\Filament\Management\Resources\Clients\Pages\ListClients;
use App\Filament\Management\Resources\Clients\Pages\ManageClientActivities;
use App\Filament\Management\Resources\Clients\Pages\ManageClientContacts;
use App\Filament\Management\Resources\Clients\Pages\ManageClientInvoices;
use App\Filament\Management\Resources\Clients\Pages\ManageClientRetainers;
use App\Filament\Management\Resources\Clients\Pages\ManageClientWebsites;
use App\Filament\Management\Resources\Clients\Pages\ViewClient;
use App\Filament\Management\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Management\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Management\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Management\Resources\Retainers\Pages\CreateRetainer;
use App\Filament\Management\Resources\Retainers\Pages\ListRetainers;
use App\Filament\Management\Resources\Websites\Pages\CreateWebsite;
use App\Filament\Management\Resources\Websites\Pages\ListWebsites;
use App\Filament\Management\Resources\Websites\Pages\ViewWebsite;
use App\Filament\Management\Widgets\RevenueChartWidget;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\Retainer;
use App\Models\Settings;
use App\Models\Website;
use App\Support\BillingIdentity;
use Filament\Actions\Testing\TestAction;

use function Pest\Livewire\livewire;

it('renders the list pages', function (string $page) {
    livewire($page)->assertOk();
})->with([
    ListClients::class,
    ListWebsites::class,
    ListInvoices::class,
    ListRetainers::class,
]);

it('renders the create pages', function (string $page) {
    livewire($page)->assertOk();
})->with([
    CreateClient::class,
    CreateWebsite::class,
    CreateInvoice::class,
    CreateRetainer::class,
]);

it('renders the client view page', function () {
    $client = Client::factory()
        ->has(Website::factory())
        ->has(Invoice::factory())
        ->has(Retainer::factory())
        ->create();

    livewire(ViewClient::class, ['record' => $client->id])
        ->assertOk();
});

it('renders the client sub-navigation pages', function (string $page) {
    $client = Client::factory()
        ->has(Website::factory())
        ->has(Invoice::factory())
        ->has(Retainer::factory())
        ->has(Contact::factory())
        ->create();

    livewire($page, ['record' => $client->id])
        ->assertOk();
})->with([
    [ManageClientWebsites::class],
    [ManageClientInvoices::class],
    [ManageClientRetainers::class],
    [ManageClientContacts::class],
    [ManageClientActivities::class],
]);

it('renders the website view page', function () {
    $website = Website::factory()->create();

    livewire(ViewWebsite::class, ['record' => $website->id])
        ->assertOk();
});

it('creates an invoice with lines and computes totals', function () {
    Settings::set(BillingIdentity::KEY, ['vat_regime' => VatRegime::Standard->value, 'vat_number' => 'NL000000000B00']);
    $client = Client::factory()->create();

    livewire(CreateInvoice::class)
        ->fillForm([
            'client_id' => $client->id,
            'issue_date' => today()->toDateString(),
            'due_date' => today()->addDays(14)->toDateString(),
            'vat_rate' => 21,
            'lines' => [
                [
                    'description' => 'Development work',
                    'quantity' => 2,
                    'unit_price' => 100,
                    'amount' => 200,
                ],
            ],
        ])
        ->call('create')
        ->assertNotified()
        ->assertHasNoFormErrors();

    $invoice = Invoice::query()->latest('id')->first();

    expect($invoice)->not->toBeNull()
        ->and((float) $invoice->subtotal)->toBe(200.0)
        ->and((float) $invoice->vat_amount)->toBe(42.0)
        ->and((float) $invoice->total)->toBe(242.0)
        ->and($invoice->vat_regime)->toBe(VatRegime::Standard)
        ->and($invoice->issuer['vat_number'])->toBe('NL000000000B00');
});

it('never charges VAT on a hand-made invoice without a VAT registration', function () {
    $form = [
        'client_id' => Client::factory()->create()->id,
        'lines' => [['description' => 'Work', 'quantity' => 1, 'unit_price' => 100]],
    ];

    livewire(CreateInvoice::class)
        ->fillForm([...$form, 'vat_rate' => 21])
        ->call('create')
        ->assertHasFormErrors(['vat_rate']);

    livewire(CreateInvoice::class)
        ->fillForm($form)
        ->call('create')
        ->assertHasNoFormErrors();

    $invoice = Invoice::query()->sole();

    expect((float) $invoice->total)->toBe(100.0)
        ->and($invoice->vat_regime)->toBe(VatRegime::NotRegistered)
        ->and($invoice->vat_note)->not->toBeNull()
        ->and($invoice->issuer)->not->toBeNull();
});

it('transitions an invoice from draft to sent to paid', function () {
    $invoice = Invoice::factory()->draft()->create();

    livewire(ListInvoices::class)
        ->loadTable()
        ->callAction(TestAction::make('markSent')->table($invoice));

    expect($invoice->refresh()->status)->toBe(InvoiceStatus::Sent);

    livewire(ListInvoices::class)
        ->loadTable()
        ->callAction(TestAction::make('markPaid')->table($invoice));

    expect($invoice->refresh()->status)->toBe(InvoiceStatus::Paid)
        ->and($invoice->paid_at)->not->toBeNull();
});

it('duplicates an invoice as a new draft', function () {
    Settings::set(BillingIdentity::KEY, ['vat_regime' => VatRegime::Standard->value, 'vat_number' => 'NL000000000B00']);

    // A retainer invoice: its period is unique, so it must not be copied.
    $invoice = Invoice::factory()->for(Retainer::factory())->create(['period_start' => today()]);
    $invoice->lines()->create([
        'description' => 'Line',
        'quantity' => 1,
        'unit_price' => 100,
        'amount' => 100,
    ]);
    $invoice->recalculateTotals();

    livewire(ListInvoices::class)
        ->loadTable()
        ->callAction(TestAction::make('duplicate')->table($invoice));

    $copy = Invoice::query()->latest('id')->first();

    expect($copy->id)->not->toBe($invoice->id)
        ->and($copy->status)->toBe(InvoiceStatus::Draft)
        ->and($copy->number)->not->toBe($invoice->number)
        ->and($copy->lines()->count())->toBe(1)
        ->and((float) $copy->total)->toBe(121.0)
        ->and($copy->retainer_id)->toBeNull()
        ->and($copy->issuer['vat_number'])->toBe('NL000000000B00');
});

it('only deletes invoices that never went out', function () {
    $sent = Invoice::factory()->sent()->create();
    $draft = Invoice::factory()->draft()->create();

    livewire(EditInvoice::class, ['record' => $sent->id])->assertActionHidden('delete');
    livewire(EditInvoice::class, ['record' => $draft->id])->callAction('delete');

    $sent->delete();

    expect(Invoice::query()->pluck('id')->all())->toBe([$sent->id]);
});

it('keeps a client that has invoices', function () {
    $client = Client::factory()->has(Invoice::factory())->create();
    $prospect = Client::factory()->create();

    livewire(EditClient::class, ['record' => $client->id])->assertActionHidden('delete');
    livewire(ListClients::class)
        ->loadTable()
        ->selectTableRecords([$client->id, $prospect->id])
        ->callAction(TestAction::make('delete')->table()->bulk());

    expect(Client::query()->pluck('id')->all())->toBe([$client->id])
        ->and(Invoice::query()->count())->toBe(1);
});

it('dates a payment set through the form and leaves credited invoices out of paid revenue', function () {
    $invoice = Invoice::factory()->sent()->create(['issue_date' => today()]);
    $invoice->lines()->create(['description' => 'Line', 'quantity' => 1, 'unit_price' => 100]);
    $invoice->recalculateTotals();

    livewire(EditInvoice::class, ['record' => $invoice->id])
        ->fillForm(['status' => InvoiceStatus::Paid])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($invoice->refresh()->paid_at)->not->toBeNull();

    $paidThisMonth = function (): float {
        $data = (fn (): array => $this->getData())->call(livewire(RevenueChartWidget::class)->instance());

        return (float) last($data['datasets'][1]['data']);
    };

    expect($paidThisMonth())->toBe(121.0);

    $invoice->update(['status' => InvoiceStatus::Credited]);

    expect($paidThisMonth())->toBe(0.0);
});
