<?php

namespace App\Filament\Resources\EmailCampaignResource\Pages;

use App\Filament\Resources\EmailCampaignResource;
use App\Mail\StoreCampaignMail;
use App\Models\NewsletterSubscriber;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;

class EditEmailCampaign extends EditRecord
{
    protected static string $resource = EmailCampaignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('send')
                ->label('Send campaign')
                ->requiresConfirmation()
                ->action(function () {
                    $record = $this->getRecord();
                    $emails = NewsletterSubscriber::query()->where('is_active', true)->pluck('email');
                    foreach ($emails as $email) {
                        Mail::to($email)->send(new StoreCampaignMail($record->subject, $record->body));
                    }
                    $record->update(['sent_at' => now(), 'recipients_count' => $emails->count()]);
                    Notification::make()->title('Sent to '.$emails->count().' subscribers')->success()->send();
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
