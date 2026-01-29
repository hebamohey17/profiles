<?php

namespace App\Filament\Resources\ResumeResource\Pages;

use App\Filament\Resources\ResumeResource;
use App\Models\Section;
use Filament\Resources\Pages\CreateRecord;

class CreateResume extends CreateRecord
{
    protected static string $resource = ResumeResource::class;

    protected function afterCreate(): void
    {
        $this->attachAllSectionsInOrder();
    }

    protected function attachAllSectionsInOrder(): void
    {
        $sections = Section::orderBy('id')->get();
        $order = 0;

        foreach ($sections as $section) {
            $this->record->sections()->attach($section->id, ['order' => $order++]);
        }
    }
}
