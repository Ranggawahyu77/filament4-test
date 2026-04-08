<?php

namespace App\Filament\Resources\Customers\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;

class FailedAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'failed';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->mountUsing(function ($form, $record) {
            // This ensures the record is properly bound to the form
            $form->fill();
        });

        $this->schema([
            TextInput::make('reason'),
            TextInput::make('message')
                ->helperText(fn ($record) => 'The system will process a refund and the balance will be increased by the specified amount of '.($record->id).' for this transaction')
                ->visible(fn (Model $record) => $record->id === 1),
            TextInput::make('password')
                ->password()
                ->revealable()
                ->required(),
        ]);

        // Access the record using the $record parameter in the action closure
        $this->action(function (array $data) {
            // Access record via the Livewire component
            $record = $this->getRecord();
            dd($record, $data, 'oke');
        });
    }
}
