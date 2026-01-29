<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use App\Models\Section;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class GalleryImagesRelationManager extends BaseResumeRelationManager
{
    protected static string $relationship = 'galleryImages';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return Section::titleForType('gallery', 'Gallery');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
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
            Forms\Components\FileUpload::make('image_path')
                ->image()
                ->directory('resumes/gallery')
                ->required()
                ->columnSpanFull(),
            Forms\Components\TextInput::make('title')->maxLength(255),
            Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull(),
        ];
    }

    /** @return array<int, Tables\Columns\Column> */
    protected function tableColumns(): array
    {
        return [
            Tables\Columns\ImageColumn::make('image_path')->disk('public'),
            Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('description')->limit(50),
        ];
    }

    protected function withNextPosition(array $data): array
    {
        $data['position'] = $this->nextPosition();

        return $data;
    }
}
