<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    protected string $view = 'filament.pages.manage-site-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Site Settings';

    protected static ?string $navigationLabel = 'Site Settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    Section::make('Company')
                        ->columns(2)
                        ->schema([
                            TextInput::make('company_name')
                                ->label('Company name')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Short form, used in the header and footer.'),

                            TextInput::make('legal_name')
                                ->label('Legal name')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Full registered name, used in the copyright line.'),

                            TextInput::make('tagline')
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ]),

                    Section::make('Homepage hero')
                        ->columns(2)
                        ->schema([
                            TextInput::make('hero_eyebrow')
                                ->label('Eyebrow')
                                ->maxLength(255),

                            TextInput::make('hero_heading')
                                ->label('Heading')
                                ->required()
                                ->maxLength(255),

                            Textarea::make('hero_subheading')
                                ->label('Sub-heading')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),

                    Section::make('About')
                        ->columns(2)
                        ->schema([
                            TextInput::make('about_heading')
                                ->label('Heading')
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Textarea::make('about_intro')
                                ->label('Introduction')
                                ->rows(4)
                                ->columnSpanFull(),

                            Textarea::make('mission')->rows(3),
                            Textarea::make('vision')->rows(3),
                        ]),

                    Section::make('Credibility figures')
                        ->description('Shown on the homepage and about page. Leave blank to hide a figure entirely.')
                        ->columns(4)
                        ->schema([
                            TextInput::make('years_experience')
                                ->label('Years experience')
                                ->numeric()
                                ->minValue(0),

                            TextInput::make('countries_served')
                                ->label('Countries served')
                                ->numeric()
                                ->minValue(0),

                            TextInput::make('clients_served')
                                ->label('Clients served')
                                ->numeric()
                                ->minValue(0),

                            TextInput::make('annual_volume')
                                ->label('Annual volume')
                                ->maxLength(255)
                                ->placeholder('1 Million+ metres'),
                        ]),

                    Section::make('Contact details')
                        ->columns(2)
                        ->schema([
                            TextInput::make('address_line_1')->label('Address line 1')->maxLength(255),
                            TextInput::make('address_line_2')->label('Address line 2')->maxLength(255),
                            TextInput::make('phone')->tel()->maxLength(255),
                            TextInput::make('fax')->maxLength(255),
                            TextInput::make('email')->label('General email')->email()->maxLength(255),
                            TextInput::make('sales_email')->label('Sales email')->email()->maxLength(255),
                        ]),

                    Section::make('Social links')
                        ->description('Left blank, the footer icons fall back to a non-link.')
                        ->columns(3)
                        ->schema([
                            TextInput::make('linkedin_url')->label('LinkedIn')->url()->maxLength(255),
                            TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(255),
                            TextInput::make('youtube_url')->label('YouTube')->url()->maxLength(255),
                        ]),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Save settings')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $record = $this->getRecord() ?? new SiteSetting;

        $record->fill($this->form->getState());
        $record->save();

        Notification::make()
            ->success()
            ->title('Site settings saved')
            ->body('The public site now reflects these values.')
            ->send();
    }

    public function getRecord(): ?SiteSetting
    {
        return SiteSetting::query()->first();
    }
}
