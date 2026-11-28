<?php

namespace App\Console\Commands;

use App\Services\RegistrationWorkflow;
use Illuminate\Console\Command;

class ExpireRegistrations extends Command
{
    protected $signature = 'registrations:expire';
    protected $description = 'Expire unpaid tournament registrations and release reserved slots';

    public function handle(RegistrationWorkflow $workflow): int
    {
        $windows = $workflow->syncRegistrationWindows();
        $this->info('Jadwal turnamen diperbarui: '.$windows);
        $this->info('Registrasi kedaluwarsa diproses: '.$workflow->expireDue());
        return self::SUCCESS;
    }
}
