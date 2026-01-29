<?php

namespace App\Filament\Resources\ResumeResource\RelationManagers;

use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;

abstract class BaseResumeRelationManager extends RelationManager
{
    public function form(Form $form): Form
    {
        return $form->schema($this->formSchema());
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    abstract protected function formSchema(): array;

    protected function nextPosition(): int
    {
        $max = $this->getOwnerRecord()->{static::$relationship}()->max('position') ?? -1;

        return $max + 1;
    }
}
