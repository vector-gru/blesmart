<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeysCommand extends Command
{
    protected $signature   = 'webpush:generate-keys';
    protected $description = 'Generate VAPID public/private key pair for Web Push and print the .env entries';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();

        $this->newLine();
        $this->line('<fg=green>✔ VAPID keys generated.</> Copy these lines into your <fg=yellow>.env</> file:');
        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY=' . $keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY=' . $keys['privateKey']);
        $this->line('VAPID_SUBJECT=' . config('app.url', 'https://yourdomain.com'));
        $this->newLine();
        $this->line('<fg=yellow>Keep the private key secret — never commit it to version control.</>');
        $this->newLine();

        return self::SUCCESS;
    }
}
