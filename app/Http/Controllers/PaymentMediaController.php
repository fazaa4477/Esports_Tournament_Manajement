<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentMediaController extends Controller
{
    public function captainProof(Request $request, Registration $registration): BinaryFileResponse
    {
        abort_unless($registration->team()->where('captain_id', $request->user()->id)->exists(), 404);
        return $this->file($registration->proof_path);
    }

    public function organizerProof(Request $request, Registration $registration): BinaryFileResponse
    {
        abort_unless($registration->tournament()->where('organizer_id', $request->user()->id)->exists(), 404);
        return $this->file($registration->proof_path);
    }

    public function captainQris(Request $request, Tournament $tournament): BinaryFileResponse
    {
        abort_unless(Registration::where('tournament_id', $tournament->id)
            ->whereHas('team', fn ($query) => $query->where('captain_id', $request->user()->id))->exists(), 404);
        return $this->file($tournament->qris_path);
    }

    private function file(?string $path): BinaryFileResponse
    {
        abort_if(! $path, 404);
        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return response()->file($disk->path($path), [
                    'Cache-Control' => 'private, no-store',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }
        abort(404);
    }
}
