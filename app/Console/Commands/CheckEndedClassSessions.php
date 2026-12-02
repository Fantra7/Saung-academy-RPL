<?php

namespace App\Console\Commands;

use App\Jobs\SendSessionEndedNotificationJob;
use App\Models\ClassSession;
use Illuminate\Console\Command;

class CheckEndedClassSessions extends Command
{
    protected $signature = 'sessions:notify-ended {--sync} {--force}';

    protected $description = 'Notify guardians when class sessions have ended';

    public function handle(): int
    {
        $sessions = ClassSession::query()
            ->with('course')
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->when(
                $this->option('force'),
                fn ($query) => $query->whereDate('session_date', '<=', today()),
                fn ($query) => $query->whereRaw('(session_date + end_time) <= ?', [now()->toDateTimeString()]),
            )
            ->orderBy('session_date')
            ->orderBy('end_time')
            ->get();

        if ($sessions->isEmpty()) {
            $this->info('Tidak ada sesi kelas yang perlu diproses.');

            return self::SUCCESS;
        }

        foreach ($sessions as $session) {
            if ($this->option('sync')) {
                SendSessionEndedNotificationJob::dispatchSync($session);
            } else {
                SendSessionEndedNotificationJob::dispatch($session);
            }

            $this->line(sprintf(
                'Sesi #%d — %s (%s %s) %s.',
                $session->id,
                $session->course?->name ?? 'Kursus tidak ditemukan',
                $session->session_date->format('Y-m-d'),
                substr((string) $session->end_time, 0, 5),
                $this->option('sync') ? 'diproses sinkron' : 'dikirim ke antrean',
            ));
        }

        $this->info(sprintf('%d sesi diproses.', $sessions->count()));

        return self::SUCCESS;
    }
}
