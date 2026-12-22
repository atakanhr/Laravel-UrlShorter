<?php

namespace App\Filament\Resources\Links;

use App\Filament\Resources\Links\Pages\ManageLinks;
use App\Models\Link;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('url')
                ->label('Long URL')
                ->required()
                ->rule('url:http,https')
                ->maxLength(2048)
                ->rule(fn (?Link $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record) {
                    $taken = Link::where('url_hash', Link::hash((string) $value))->whereKeyNot($record?->id)->first();

                    if ($taken) {
                        $fail("This URL already has a short link: {$taken->shortUrl()}");
                    }
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('code')
                    ->label('Short link')
                    ->formatStateUsing(fn (Link $record) => $record->shortUrl())
                    ->copyable()
                    ->copyableState(fn (Link $record) => $record->shortUrl())
                    ->tooltip('Click to copy')
                    ->searchable(),
                TextColumn::make('url')
                    ->label('Long URL')
                    ->limit(40)
                    ->tooltip(fn (Link $record) => $record->url)
                    ->url(fn (Link $record) => $record->url, shouldOpenInNewTab: true)
                    ->searchable(),
                TextColumn::make('clicks')->numeric()->sortable(),
                TextColumn::make('last_clicked_at')->label('Last click')->since()->placeholder('Never')->sortable(),
                TextColumn::make('created_at')->label('Created')->date()->sortable(),
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLinks::route('/')];
    }
}
