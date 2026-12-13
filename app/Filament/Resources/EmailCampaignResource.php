<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmailCampaignResource\Pages;
use App\Mail\StoreCampaignMail;
use App\Models\EmailCampaign;
use App\Models\NewsletterSubscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class EmailCampaignResource extends Resource
{
    protected static ?string $model = EmailCampaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Email marketing';

    protected static ?string $modelLabel = 'Campaign';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('subject')->required()->maxLength(180)->columnSpanFull(),
            Forms\Components\Textarea::make('body')->required()->rows(10)->columnSpanFull()
                ->helperText('Sent to every active newsletter subscriber.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('recipients_count')->label('Sent to'),
                Tables\Columns\TextColumn::make('sent_at')->dateTime()->placeholder('Not sent'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('send')
                    ->label('Send')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->modalDescription('This emails every active subscriber.')
                    ->action(function (EmailCampaign $record) {
                        $emails = NewsletterSubscriber::query()->where('is_active', true)->pluck('email');
                        foreach ($emails as $email) {
                            Mail::to($email)->send(new StoreCampaignMail($record->subject, $record->body));
                        }
                        $record->update([
                            'sent_at' => now(),
                            'recipients_count' => $emails->count(),
                        ]);
                        Notification::make()
                            ->title($emails->isEmpty() ? 'No active subscribers' : 'Campaign sent to '.$emails->count().' people')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmailCampaigns::route('/'),
            'create' => Pages\CreateEmailCampaign::route('/create'),
            'edit' => Pages\EditEmailCampaign::route('/{record}/edit'),
        ];
    }
}
