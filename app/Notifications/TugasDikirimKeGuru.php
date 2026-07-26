<?php

namespace App\Notifications;

use App\Models\PengumpulanTugas;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TugasDikirimKeGuru extends Notification
{
    use Queueable;

    protected $pengumpulan;
    protected $siswa;
    protected $tugas;

    public function __construct(PengumpulanTugas $pengumpulan)
    {
        $this->pengumpulan = $pengumpulan;
        $this->siswa = $pengumpulan->siswa;
        $this->tugas = $pengumpulan->tugas;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📝 Tugas Baru Dikirim - AKITECH')
            ->greeting('Halo, ' . $notifiable->nama_lengkap . '!')
            ->line('Siswa **' . $this->siswa->nama_lengkap . '** telah mengirimkan tugas:')
            ->line('📄 **' . $this->tugas->judul . '**')
            ->line('📅 Dikirim pada: ' . $this->pengumpulan->created_at->format('d M Y, H:i'))
            ->action('🔍 Lihat Tugas', url('/guru/tugas/' . $this->tugas->id))
            ->line('Silakan segera periksa dan nilai tugas ini.')
            ->salutation('Salam, AKITECH Learning Platform');
    }
}