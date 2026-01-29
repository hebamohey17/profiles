<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers\Concerns;

use Filament\Forms;
use Illuminate\Database\Eloquent\Model;

trait HasStillCurrentDates
{
    /** @return array<int, Forms\Components\Component> */
    protected function stillCurrentDateFields(): array
    {
        return [
            Forms\Components\Checkbox::make('still_current')
                ->label('Still current')
                ->default(true)
                ->dehydrated(false)
                ->live(),
            Forms\Components\DatePicker::make('end_date')
                ->native(false)
                ->visible(fn (Forms\Get $get): bool => ! $get('still_current')),
        ];
    }

    protected function normalizeStillCurrentDates(array $data): array
    {
        $data['end_date'] = ($data['still_current'] ?? true) ? null : ($data['end_date'] ?? null);
        unset($data['still_current']);

        return $data;
    }

    protected function fillFormWithStillCurrent(Model $record): array
    {
        return array_merge($record->toArray(), [
            'still_current' => $record->end_date === null,
        ]);
    }
}
