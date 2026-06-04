<?php

namespace App\Filament\Admin\Resources\Sequences;

use App\Filament\Admin\Resources\Sequences\Pages\CreateSequence;
use App\Filament\Admin\Resources\Sequences\Pages\EditSequence;
use App\Filament\Admin\Resources\Sequences\Pages\ListSequences;
use App\Filament\Admin\Resources\Sequences\Pages\ViewSequence;
use App\Filament\Admin\Resources\Sequences\Schemas\SequenceForm;
use App\Filament\Admin\Resources\Sequences\Schemas\SequenceInfolist;
use App\Filament\Admin\Resources\Sequences\Tables\SequencesTable;
use App\Models\Sequence;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SequenceResource extends Resource
{
    protected static ?string $model = Sequence::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SequenceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SequenceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SequencesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSequences::route('/'),
            'create' => CreateSequence::route('/create'),
            'view' => ViewSequence::route('/{record}'),
            'edit' => EditSequence::route('/{record}/edit'),
        ];
    }
}
