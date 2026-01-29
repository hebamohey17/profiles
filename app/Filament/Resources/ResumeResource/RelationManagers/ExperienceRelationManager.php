<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use App\Filament\Resources\ResumeResource\RelationManagers\Concerns\HasStillCurrentDates;
use App\Models\Section;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ExperienceRelationManager extends BaseResumeRelationManager
{
    use HasStillCurrentDates;

    protected static string $relationship = 'experiences';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return Section::titleForType('experience', 'Experience');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('company')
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
            Forms\Components\TextInput::make('company')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('job_title')
                ->required()
                ->maxLength(255),
            Forms\Components\DatePicker::make('start_date')
                ->required()
                ->native(false),
            ...$this->stillCurrentDateFields(),
            Forms\Components\Textarea::make('responsibilities')
                ->required()
                ->rows(4)
                ->columnSpanFull(),
        ];
    }

    /** @return array<int, Tables\Columns\Column> */
    protected function tableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('company')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('job_title')->searchable()->sortable(),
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
