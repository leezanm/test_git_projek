<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Permohonan;
use App\Policies\PermohonanPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Permohonan::class, PermohonanPolicy::class);

        VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
            $pqcIdHint = $notifiable->no_ssm
                ? 'PQC'.strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $notifiable->no_ssm))
                : 'PQC+No SSM anda';

            return (new MailMessage)
                ->subject('Pengesahan E-mel Akaun SP3-POC PQC')
                ->greeting('Salam sejahtera,')
                ->line('Terima kasih kerana mendaftar di sistem SP3-POC PQC.')
                ->line('Sila sahkan alamat e-mel anda dengan menekan butang di bawah.')
                ->action('Sahkan E-mel', $url)
                ->line('Pautan ini sah selama 24 jam.')
                ->line('Penting untuk log masuk peserta: gunakan ID dalam format PQC+No SSM (contoh: '.$pqcIdHint.').')
                ->line('Jangan masukkan No SSM sahaja tanpa awalan PQC.');
        });
    }
}
