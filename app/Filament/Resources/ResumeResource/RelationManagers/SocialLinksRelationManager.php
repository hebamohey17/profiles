<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use App\Models\Section;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SocialLinksRelationManager extends BaseResumeRelationManager
{
    protected static string $relationship = 'socialLinks';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return Section::titleForType('social_media', 'Social Media');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('link')
            ->columns($this->tableColumns())
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->withNextPosition($data)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            Forms\Components\TextInput::make('link')
                ->url()
                ->required()
                ->maxLength(255)
                ->placeholder('https://linkedin.com/in/username'),
            Forms\Components\TextInput::make('logo')
                ->url()
                ->maxLength(255)
                ->placeholder('https://example.com/icon.svg')
                ->helperText('URL to icon or logo image'),
        ];
    }

    /** @return array<int, Tables\Columns\Column> */
    protected function tableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('link')
                ->url(fn ($record) => $record->link)
                ->limit(40)
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('logo')
                ->limit(30)
                ->searchable(),
        ];
    }

    protected function withNextPosition(array $data): array
    {
        $data['position'] = $this->nextPosition();

        return $data;
    }
}
