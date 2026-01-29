<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Section Order';

    public function form(Form $form): Form
    {
        return $form->schema($this->attachFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns($this->tableColumns())
            ->modifyQueryUsing(fn ($query) => $query->orderBy('resume_section.order', 'asc'))
            ->filters([])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->form(fn (Tables\Actions\AttachAction $action): array => [$action->getRecordSelect()])
                    ->mutateFormDataUsing(fn (array $data): array => $this->assignNextOrder($data)),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->form(fn (Model $record) => $this->editOrderForm($record)),
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ]);
    }

    /** @return array<int, Forms\Components\Component> */
    protected function attachFormSchema(): array
    {
        return [
            Forms\Components\Select::make('section_id')
                ->label('Section')
                ->relationship('section', 'title')
                ->required()
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('order')
                ->label('Order')
                ->numeric()
                ->required()
                ->default(0),
        ];
    }

    /** @return array<int, Tables\Columns\Column> */
    protected function tableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('type')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('pivot.order')
                ->label('Order')
                ->sortable(query: fn ($query, string $direction) => $query->orderBy('resume_section.order', $direction)),
        ];
    }

    /** @return array<int, Forms\Components\Component> */
    protected function editOrderForm(Model $record): array
    {
        $ownerRecord = $this->getOwnerRecord();
        $pivotId = $record->pivot->id ?? null;

        return [
            Forms\Components\TextInput::make('order')
                ->label('Order')
                ->numeric()
                ->required()
                ->minValue(0)
                ->rules([
                    Rule::unique('resume_section', 'order')
                        ->where('resume_id', $ownerRecord->id)
                        ->ignore($pivotId, 'id'),
                ]),
        ];
    }

    protected function assignNextOrder(array $data): array
    {
        $resumeId = $this->getOwnerRecord()->id;
        $data['order'] = ((int) DB::table('resume_section')->where('resume_id', $resumeId)->max('order')) + 1;

        return $data;
    }
}
