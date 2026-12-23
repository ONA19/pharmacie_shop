<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestMail extends Command
{
    protected $signature = 'medi:test-mail {email? : Adresse destinataire (par défaut MAIL_FROM_ADDRESS)}';

    protected $description = 'Envoie un e-mail de test via la configuration SMTP active';

    public function handle(): int
    {
        $recipient = $this->argument('email') ?: config('mail.from.address');

        if (! $recipient) {
            $this->error('Aucune adresse e-mail destinataire configurée.');

            return self::FAILURE;
        }

        if (config('mail.default') === 'smtp' && empty(config('mail.mailers.smtp.password'))) {
            $this->error('MAIL_PASSWORD est vide dans .env. Ajoutez votre mot de passe d\'application Google (16 caractères) puis relancez.');

            return self::FAILURE;
        }

        Mail::raw(
            'Ceci est un e-mail de test envoyé depuis Medi Express (Laravel SMTP).',
            fn ($message) => $message->to($recipient)->subject('Test SMTP — Medi Express')
        );

        $this->info("E-mail de test envoyé avec succès à {$recipient} via ".config('mail.default').'.');

        return self::SUCCESS;
    }
}
