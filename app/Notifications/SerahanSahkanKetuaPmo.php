<?php

namespace App\Notifications;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SerahanSahkanKetuaPmo extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Permohonan $permohonan,
        private readonly int $milestone,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tindakan Ketua PMO Diperlukan: Pengesahan Serahan Dokumen '.$this->milestone.'%')
            ->greeting('Salam sejahtera,')
            ->line('Sekretariat telah menghantar pengesahan dokumen fasa serahan milestone '.$this->milestone.'% untuk semakan Ketua PMO.')
            ->line('Tajuk cadangan: '.$this->permohonan->tajuk_cadangan)
            ->line('Syarikat: '.$this->permohonan->nama_syarikat)
            ->action('Semak & Sahkan Fasa Serahan Dokumen', route('serahan.index', [$this->permohonan->id, 'milestone' => $this->milestone]))
            ->line('Sila buat keputusan untuk meneruskan milestone seterusnya atau memulangkan dokumen bagi pembetulan.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'permohonan_id' => $this->permohonan->id,
            'tajuk_cadangan' => $this->permohonan->tajuk_cadangan,
            'nama_syarikat' => $this->permohonan->nama_syarikat,
            'milestone' => $this->milestone,
            'status' => $this->milestone === 100 ? 'Semakan Serahan 100%' : 'Semakan Serahan 50%',
        ];
    }
}