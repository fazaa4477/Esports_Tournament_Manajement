<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\RegistrationLog;
use App\Models\Tournament;
use App\Models\TeamPlayer;
use App\Models\User;
use App\Notifications\TournamentUpdateNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class RegistrationWorkflow
{
    public function syncRegistrationWindows(): int
    {
        $changed = 0;
        $now = now();
        Tournament::where(function ($query) use ($now) {
            $query->where(function ($window) {
                $window->whereNotNull('open_registration_at')->whereNotNull('close_registration_at');
            })->orWhere(function ($started) use ($now) {
                $started->whereNotNull('start_date')->where('start_date', '<=', $now);
            });
        })->pluck('id')->each(function ($id) use (&$changed) {
            $wasChanged = DB::transaction(function () use ($id) {
                $tournament = Tournament::whereKey($id)->lockForUpdate()->first();
                if (! $tournament || $tournament->isTerminal()) return false;
                $now = now();
                $changed = false;

                if ($tournament->start_date && $now->gte($tournament->start_date)) {
                    if ($tournament->status !== Tournament::STATUS_ONGOING) {
                        $tournament->status = Tournament::STATUS_ONGOING;
                        $changed = true;
                    }
                    if ($tournament->registration_status === Tournament::REGISTRATION_OPEN) {
                        $tournament->registration_status = Tournament::REGISTRATION_CLOSED;
                        $tournament->closed_by_schedule = true;
                        $tournament->closed_by_capacity = false;
                        $changed = true;
                    }
                    if ($changed) $tournament->save();
                    return $changed;
                }

                if ($now->lt($tournament->open_registration_at)) {
                    if ($tournament->registration_status === Tournament::REGISTRATION_OPEN || $tournament->closed_by_schedule) {
                        $tournament->registration_status = Tournament::REGISTRATION_CLOSED;
                        $tournament->closed_by_schedule = true;
                        $tournament->closed_by_capacity = false;
                        $tournament->save();
                        return true;
                    }
                    return false;
                }
                if ($now->gte($tournament->close_registration_at)) {
                    if ($tournament->registration_status === Tournament::REGISTRATION_OPEN || $tournament->closed_by_capacity) {
                        $tournament->registration_status = Tournament::REGISTRATION_CLOSED;
                        $tournament->closed_by_schedule = true;
                        $tournament->save();
                        return true;
                    }
                    return false;
                }
                if ($tournament->closed_by_schedule) {
                    if ($tournament->closed_by_capacity || $tournament->remaining_slots < 1) {
                        $tournament->registration_status = Tournament::REGISTRATION_CLOSED;
                        $tournament->closed_by_schedule = false;
                    } else {
                        $tournament->registration_status = Tournament::REGISTRATION_OPEN;
                        $tournament->closed_by_schedule = false;
                    }
                    $tournament->save();
                    return true;
                }
                return false;
            });
            $changed += (int) $wasChanged;
        });
        return $changed;
    }

    public function expireDue(): int
    {
        $ids = Registration::where('status', Registration::STATUS_UNPAID)
            ->whereNotNull('expires_at')->where('expires_at', '<=', now())->pluck('id');
        $count = 0;
        foreach ($ids as $id) {
            $expired = DB::transaction(function () use ($id) {
                $registration = Registration::whereKey($id)->lockForUpdate()->first();
                if (! $registration || $registration->status !== Registration::STATUS_UNPAID || ! $registration->expires_at || $registration->expires_at->gt(now())) return false;
                $tournament = Tournament::whereKey($registration->tournament_id)->lockForUpdate()->first();
                $registration->update(['status' => Registration::STATUS_EXPIRED]);
                $this->releaseSlot($tournament, $registration);
                $registration->team->captain->notify(new TournamentUpdateNotification('expired', $registration));
                return true;
            });
            $count += (int) $expired;
        }
        return $count;
    }

    public function releaseSlot(Tournament $tournament, Registration $registration): bool
    {
        if ($registration->slot_released_at) return false;
        if ($tournament->remaining_slots >= $tournament->max_slots) {
            throw new \LogicException('Slot tidak dapat dikembalikan karena kapasitas turnamen sudah penuh.');
        }
        $tournament->remaining_slots++;
        $registration->slot_released_at=now();
        $registration->save();
        $insideRegistrationWindow = $tournament->open_registration_at && $tournament->close_registration_at
            ? now()->gte($tournament->open_registration_at) && now()->lt($tournament->close_registration_at)
            : true;
        if (! $insideRegistrationWindow && $tournament->registration_status === Tournament::REGISTRATION_OPEN && ! $tournament->closed_by_capacity) {
            $tournament->registration_status = Tournament::REGISTRATION_CLOSED;
            $tournament->closed_by_schedule = true;
        }
        if ($tournament->closed_by_capacity && ! $tournament->closed_by_schedule && $tournament->status === Tournament::STATUS_UPCOMING && $tournament->registration_status === Tournament::REGISTRATION_CLOSED && $insideRegistrationWindow) {
            $tournament->registration_status = Tournament::REGISTRATION_OPEN;
            $tournament->closed_by_capacity = false;
        }
        $tournament->save();
        return true;
    }

    public function register(User $captain, Tournament $target, array $data): Registration
    {
        return DB::transaction(function () use ($captain, $target, $data) {
            $tournament = Tournament::whereKey($target->id)->lockForUpdate()->firstOrFail();
            $now = now();
            if (array_key_exists('players', $data)) {
                $players = collect($data['players']);
                if ($players->where('type', 'starter')->count() !== $tournament->core_players_per_team) {
                    throw ValidationException::withMessages(['players' => 'Jumlah pemain inti tidak sesuai pengaturan turnamen terbaru.']);
                }
                if ($players->where('type', 'reserve')->count() > $tournament->max_substitutes_per_team) {
                    throw ValidationException::withMessages(['players' => 'Jumlah pemain cadangan melebihi batas turnamen terbaru.']);
                }
            }
            $withinWindow = (! $tournament->open_registration_at || $now->gte($tournament->open_registration_at))
                && (! $tournament->close_registration_at || $now->lt($tournament->close_registration_at));
            if ($tournament->status !== Tournament::STATUS_UPCOMING
                || $tournament->registration_status !== Tournament::REGISTRATION_OPEN
                || ($tournament->start_date && $now->gte($tournament->start_date))
                || $tournament->remaining_slots < 1 || ! $withinWindow) {
                throw ValidationException::withMessages(['tournament' => 'Turnamen sudah ditutup atau slot telah penuh.']);
            }
            $exists = Registration::where('tournament_id', $tournament->id)
                ->whereHas('team', fn ($q) => $q->where('captain_id', $captain->id))
                ->whereIn('status', [Registration::STATUS_UNPAID, Registration::STATUS_PENDING, Registration::STATUS_VERIFIED])->exists();
            if ($exists) throw ValidationException::withMessages(['team' => 'Anda sudah memiliki pendaftaran aktif untuk turnamen ini.']);

            $team = $captain->teams()->create([
                'tournament_id' => $tournament->id, 'name' => $data['name'], 'tag' => $data['tag'],
                'contact_phone' => $data['contact_phone'], 'roster' => $data['roster'] ?? collect($data['players'] ?? [])->pluck('nickname')->implode("\n"),
            ]);
            foreach ($data['players'] ?? [] as $player) {
                TeamPlayer::create([
                    'team_id' => $team->id,
                    'name' => $player['name'],
                    'nickname' => $player['nickname'],
                    'role' => $player['role'],
                    'player_type' => $player['type'],
                ]);
            }
            $registration = null;
            for ($attempt=0; $attempt<8; $attempt++) {
                $invoice='MT-'.strtoupper(Str::random(10));
                try {
                    $registration = $team->registration()->create([
                        'tournament_id' => $tournament->id, 'invoice_code' => $invoice,
                        'amount_paid' => $tournament->entry_fee, 'status' => Registration::STATUS_UNPAID,
                        'expires_at' => now()->addHour(),
                    ]);
                    break;
                } catch (UniqueConstraintViolationException $exception) {
                    if (! Registration::where('invoice_code',$invoice)->exists() || $attempt===7) throw $exception;
                }
            }
            $tournament->remaining_slots--;
            if ($tournament->remaining_slots === 0) { $tournament->registration_status = Tournament::REGISTRATION_CLOSED; $tournament->closed_by_capacity = true; $tournament->closed_by_schedule = false; }
            $tournament->save();
            RegistrationLog::create(['registration_id' => $registration->id, 'user_id' => $captain->id, 'new_status' => 'unpaid', 'note' => 'Pendaftaran dibuat']);
            return $registration;
        });
    }
}
