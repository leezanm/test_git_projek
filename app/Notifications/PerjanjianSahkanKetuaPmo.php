<?php

namespace App\Notifications;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PerjanjianSahkanKetuaPmo extends Notification
{
    use Queueable;

    public function __construct(private readonly Permohonan $permohonan)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tindakan Ketua PMO Diperlukan: Pengesahan Fasa Perjanjian')
            ->greeting('Salam sejahtera,')
            ->line('Sekretariat telah menghantar pengesahan dokumen fasa perjanjian untuk semakan Ketua PMO.')
            ->line('Tajuk cadangan: '.$this->permohonan->tajuk_cadangan)
            ->line('Syarikat: '.$this->permohonan->nama_syarikat)
            ->action('Semak & Sahkan Fasa Perjanjian', route('perjanjian.index', $this->permohonan->id))
            ->line('Sila buat keputusan kelulusan untuk meneruskan aliran kerja permohonan.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'permohonan_id' => $this->permohonan->id,
            'tajuk_cadangan' => $this->permohonan->tajuk_cadangan,
            'nama_syarikat' => $this->permohonan->nama_syarikat,
            'status' => 'Menunggu Surat Tawaran MKN',
        ];
    }
}
