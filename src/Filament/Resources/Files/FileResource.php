<?php

declare(strict_types=1);

namespace Afea\Cms\Files\Filament\Resources\Files;

use Afea\Cms\Files\Enums\FileType;
use Afea\Cms\Files\Filament\Resources\Files\Pages\CreateFile;
use Afea\Cms\Files\Filament\Resources\Files\Pages\EditFile;
use Afea\Cms\Files\Filament\Resources\Files\Pages\ListFiles;
use Afea\Cms\Files\Models\File;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class FileResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<File> */
        return config('afea-files.models.file', File::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowUp;

    public static function getNavigationLabel(): string
    {
        return __('afea-files::file.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-files::file.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-files::file.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-files.filament.navigation_group', 'Media');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-files.filament.navigation_sort', 10);
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        $collection = (string) config('afea-files.media.collection', 'file');
        $preserve = (bool) config('afea-files.media.preserve_filenames', true);

        return $schema->components([
            Grid::make(12)->schema([
                Group::make([
                    Section::make(__('afea-files::file.basic_section'))
                        ->description(__('afea-files::file.basic_section_description'))
                        ->schema([
                            TextInput::make('name')
                                ->label(__('afea-files::file.name'))
                                ->required()
                                ->maxLength(255),

                            TextInput::make('group')
                                ->label(__('afea-files::file.group'))
                                ->helperText(__('afea-files::file.group_help'))
                                ->maxLength(255),

                            Radio::make('type')
                                ->label(__('afea-files::file.type'))
                                ->options(FileType::options())
                                ->default(FileType::Upload->value)
                                ->required()
                                ->live()
                                ->columnSpanFull(),

                            SpatieMediaLibraryFileUpload::make('file')
                                ->label(__('afea-files::file.upload'))
                                ->collection($collection)
                                ->downloadable()
                                ->openable()
                                ->preserveFilenames($preserve)
                                ->columnSpanFull()
                                ->visible(fn ($get): bool => $get('type') === FileType::Upload->value)
                                ->required(fn ($get): bool => $get('type') === FileType::Upload->value),

                            TextInput::make('link')
                                ->label(__('afea-files::file.link'))
                                ->url()
                                ->maxLength(2048)
                                ->columnSpanFull()
                                ->visible(fn ($get): bool => $get('type') === FileType::Link->value)
                                ->required(fn ($get): bool => $get('type') === FileType::Link->value),
                        ])
                        ->columns(2)
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 8]),

                Group::make([
                    Section::make(__('afea-files::file.settings_section'))
                        ->schema([
                            TextInput::make('order')
                                ->label(__('afea-files::file.order'))
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label(__('afea-files::file.is_active'))
                                ->default(true),
                        ])
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 4]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                TextColumn::make('name')
                    ->label(__('afea-files::file.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('group')
                    ->label(__('afea-files::file.group'))
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label(__('afea-files::file.type'))
                    ->badge()
                    ->formatStateUsing(fn ($state): string => (string) ($state instanceof FileType ? $state->getLabel() : $state))
                    ->color(fn ($state): string => $state instanceof FileType ? $state->getColor() : 'gray')
                    ->icon(fn ($state): ?string => $state instanceof FileType ? $state->getIcon() : null)
                    ->sortable(),

                TextColumn::make('order')
                    ->label(__('afea-files::file.order'))
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('afea-files::file.is_active'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label(__('afea-files::file.group'))
                    ->options(fn (): array => static::getModel()::query()
                        ->whereNotNull('group')
                        ->distinct()
                        ->pluck('group', 'group')
                        ->all())
                    ->native(false),

                SelectFilter::make('type')
                    ->label(__('afea-files::file.type'))
                    ->options(FileType::options())
                    ->native(false),

                TernaryFilter::make('is_active')
                    ->label(__('afea-files::file.is_active'))
                    ->native(false),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFiles::route('/'),
            'create' => CreateFile::route('/create'),
            'edit' => EditFile::route('/{record}/edit'),
        ];
    }
}
