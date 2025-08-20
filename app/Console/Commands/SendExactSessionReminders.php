<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\SessionReminderMail;
use App\Models\Session;
use Carbon\Carbon;
use App\Jobs\SendReminderEmail;

class SendExactSessionReminders extends Command
{
    protected $signature = 'reminders:send-exact-sessions';
    protected $description = 'Enviar correos justo a la hora programada de la sesión';

    public function handle()
    {
        $now = Carbon::now();
        $today = $now->toDateString();

        $nowStart = $now->copy()->startOfMinute()->format('H:i:s');
        $nowEnd = $now->copy()->endOfMinute()->format('H:i:s');

        $this->info("Buscando sesiones para hoy $today entre $nowStart y $nowEnd");

        $sessions = Session::with('group.enrollments.student')
            ->where('date', $today)
            ->whereBetween('start_time', [$nowStart, $nowEnd])
            ->get();

        if ($sessions->isEmpty()) {
            $this->info("No se encontraron sesiones para enviar recordatorios.");
            return 0;
        }

        foreach ($sessions as $session) {
            $this->info("Sesión encontrada: {$session->title} (ID: {$session->id})");

            if (!$session->group || $session->group->enrollments->isEmpty()) {
                $this->warn("Sesión sin grupo o sin estudiantes inscritos. Se omite.");
                continue;
            }

            foreach ($session->group->enrollments as $enrollment) {
                $user = $enrollment->student->user;

                if (!$user || !$user->email) {
                    $this->warn("Estudiante no válido o sin correo. Se omite.");
                    continue;
                }

                $this->info("Enviando correo a: {$user->email}");
                SendReminderEmail::dispatch($session, $user->email);
            }
        }

        $this->info("Correos enviados.");
        return 0;
    }
}
