<?php

namespace App\Notifications;

use App\Models\PengumpulanTugas;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TugasTerkirimKeSiswa extends Notification
{
    use Queueable;

    protected $pengumpulan;
    protected $tugas;

    public function __construct(PengumpulanTugas $pengumpulan)
    {
        $this->pengumpulan = $pengumpulan;
        $this->tugas = $pengumpulan->tugas;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('✅ Tugas Berhasil Dikirim - AKITECH')
            ->greeting('Halo, ' . $notifiable->nama_lengkap . '!')
            ->line('Tugas **"' . $this->tugas->judul . '"** berhasil dikirim.')
            ->line('📅 Dikirim pada: ' . $this->pengumpulan->created_at->format('d M Y, H:i'))
            ->line('📎 File: ' . basename($this->pengumpulan->file_path))
            ->line('Guru akan segera menilai tugas kamu.')
            ->line('Terima kasih telah mengerjakan tugas minggu ini!')
            ->salutation('Salam, AKITECH Learning Platform');
    }
}