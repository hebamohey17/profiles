<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use App\Filament\Resources\ResumeResource\RelationManagers\Concerns\HasStillCurrentDates;
use App\Models\Section;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class EducationRelationManager extends BaseResumeRelationManager
{
    use HasStillCurrentDates;

    protected static string $relationship = 'educations';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return Section::titleForType('education', 'Education');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('institution')
            ->columns($this->tableColumns())
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->withPositionAndStillCurrent($data)),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->fillForm(fn (Model $record) => $this->fillFormWithStillCurrent($record))
                    ->mutateFormDataUsing(fn (array $data): array => $this->normalizeStillCurrentDates($data)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('position');
    }

    /** @return array<int, Forms\Components\Component> */
    protected function formSchema(): array
    {
        return [
            Forms\Components\TextInput::make('institution')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('degree')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('field_of_study')
                ->maxLength(255),
            Forms\Components\DatePicker::make('start_date')
                ->required()
                ->native(false),
            ...$this->stillCurrentDateFields(),
            Forms\Components\Textarea::make('description')
                ->rows(3)
                ->columnSpanFull(),
        ];
    }

    /** @return array<int, Tables\Columns\Column> */
    protected function tableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('institution')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('degree')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('field_of_study')->searchable(),
            Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('end_date')
                ->date()
                ->sortable()
                ->formatStateUsing(fn ($state) => $state?->format('M j, Y') ?? 'Current'),
        ];
    }

    protected function withPositionAndStillCurrent(array $data): array
    {
        $data['position'] = $this->nextPosition();

        return $this->normalizeStillCurrentDates($data);
    }
}
