<?php

namespace App\Filament\Admin\Resources\Sequences\Pages;

use App\Filament\Admin\Resources\Sequences\SequenceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSequence extends ViewRecord
{
    protected static string $resource = SequenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
