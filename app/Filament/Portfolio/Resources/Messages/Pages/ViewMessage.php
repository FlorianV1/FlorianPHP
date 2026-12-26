<?php

namespace App\Filament\Portfolio\Resources\Messages\Pages;

use App\Filament\Portfolio\Resources\Messages\MessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->record->markAsRead();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('notSpam')
                ->label('Not spam')
                ->icon(Heroicon::OutlinedInboxArrowDown)
                ->visible(fn (ContactMessage $record): bool => $record->is_spam)
                ->action(fn (ContactMessage $record) => $record->update(['is_spam' => false]))
                ->successNotificationTitle('Moved to the inbox'),
            DeleteAction::make(),
        ];
    }
}
