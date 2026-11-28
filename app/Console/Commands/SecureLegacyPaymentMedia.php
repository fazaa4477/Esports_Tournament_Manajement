<?php

namespace App\Console\Commands;

use App\Models\Registration;
use App\Models\Tournament;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SecureLegacyPaymentMedia extends Command
{
    protected $signature = 'payments:secure-legacy-media {--delete-public : Delete verified public payment copies after every referenced file is verified}';
    protected $description = 'Audit and move legacy payment proofs and QRIS images from public storage to private storage';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $references = [];

        Registration::whereNotNull('proof_path')->get(['id', 'proof_path'])->each(function ($registration) use (&$references) {
            $references[$registration->proof_path][] = ['type' => 'proof', 'id' => $registration->id];
        });
        Tournament::whereNotNull('qris_path')->get(['id', 'qris_path'])->each(function ($tournament) use (&$references) {
            $references[$tournament->qris_path][] = ['type' => 'qris', 'id' => $tournament->id];
        });

        $paths = collect(array_keys($references))
            ->merge($public->allFiles('payment-proofs'))
            ->unique()->values();

        $verified = 0;
        $skipped = 0;
        $missing = [];
        $conflicts = [];
        $failures = [];
        $successfulPaths = [];
        $skippedPaths = [];
        $verifiedPublicCopies = [];
        $pathUpdates = [];

        foreach ($paths as $path) {
            if (! $this->isSafeRelativePath($path)) {
                $failures[] = "Path tidak valid: {$path}";
                continue;
            }

            $publicExists = $public->exists($path);
            $privateExists = $private->exists($path);
            if (! $publicExists && ! $privateExists) {
                $missing[] = $path;
                continue;
            }

            $sharedWithPoster = Tournament::where('poster_path', $path)->exists();
            if ($sharedWithPoster) {
                $conflicts[] = $path.' (path payment dipakai poster publik)';
                $target = $this->privatePathFor($path);
                $source = $publicExists ? $public : $private;
                if (! $this->copyAndVerify($source, $path, $private, $target)) {
                    $failures[] = "Salinan privat untuk path konflik gagal diverifikasi: {$path}";
                    continue;
                }

                $verified++;
                $pathUpdates[$path] = $target;
                $successfulPaths[] = "{$path} -> {$target}";
                $this->line("Konflik ditemukan; media payment disiapkan di {$target}, poster publik tetap di {$path}.");
                continue;
            }

            if ($publicExists && $privateExists) {
                $publicHash = $this->sha256($public, $path);
                $privateHash = $this->sha256($private, $path);
                if (! $publicHash || ! $privateHash || ! hash_equals($publicHash, $privateHash)) {
                    $failures[] = "Hash SHA-256 public/private tidak cocok atau tidak dapat dibaca: {$path}";
                    continue;
                }
                $verified++;
                $skipped++;
                $skippedPaths[] = $path.' (public/private SHA-256 cocok)';
                $verifiedPublicCopies[] = $path;
                continue;
            }

            if ($publicExists) {
                if (! $this->copyAndVerify($public, $path, $private, $path)) {
                    $failures[] = "File gagal disalin atau hash SHA-256 tidak cocok: {$path}";
                    continue;
                }
                $verified++;
                $successfulPaths[] = $path;
                $verifiedPublicCopies[] = $path;
                continue;
            }

            // No public baseline exists; ensure the private file is readable and has a SHA-256 digest.
            if (! $this->sha256($private, $path)) {
                $failures[] = "File privat tidak dapat dibaca/hash: {$path}";
                continue;
            }
            $verified++;
            $skipped++;
            $skippedPaths[] = $path.' (sudah privat; SHA-256 berhasil dihitung)';
        }

        if ($pathUpdates !== []) {
            try {
                DB::transaction(function () use ($pathUpdates) {
                    foreach ($pathUpdates as $oldPath => $newPath) {
                        $registrationIds = Registration::where('proof_path', $oldPath)->lockForUpdate()->pluck('id');
                        if ($registrationIds->isNotEmpty()) {
                            Registration::whereIn('id', $registrationIds)->where('proof_path', $oldPath)->update(['proof_path' => $newPath]);
                        }

                        $tournamentIds = Tournament::where('qris_path', $oldPath)->lockForUpdate()->pluck('id');
                        if ($tournamentIds->isNotEmpty()) {
                            Tournament::whereIn('id', $tournamentIds)->where('qris_path', $oldPath)->update(['qris_path' => $newPath]);
                        }
                    }
                });
            } catch (Throwable $exception) {
                $failures[] = 'Referensi database untuk media dengan path konflik gagal diperbarui: '.$exception->getMessage();
            }
        }

        // Public deletion is a second phase: no file is removed if any media is missing,
        // any path conflicts, or any copy/reference/hash operation failed.
        if ($this->option('delete-public') && $missing === [] && $conflicts === [] && $failures === []) {
            foreach ($verifiedPublicCopies as $path) {
                if (Tournament::where('poster_path', $path)->exists()) {
                    $skipped++;
                    $skippedPaths[] = $path.' (dipertahankan karena menjadi poster publik)';
                    $this->line("Tidak dihapus karena masih digunakan poster publik: {$path}");
                    continue;
                }

                if (! $public->exists($path)) continue;
                $publicHash = $this->sha256($public, $path);
                $privateHash = $private->exists($path) ? $this->sha256($private, $path) : null;
                if (! $publicHash || ! $privateHash || ! hash_equals($publicHash, $privateHash)) {
                    $failures[] = "Hash berubah sebelum penghapusan public; file dibiarkan: {$path}";
                    continue;
                }
                if (! $public->delete($path)) {
                    $failures[] = "File public gagal dihapus setelah verifikasi: {$path}";
                } else {
                    $successfulPaths[] = $path.' (salinan publik dihapus setelah hash diverifikasi)';
                }
            }
        }

        $this->newLine();
        $this->info('Berhasil diverifikasi: '.$verified);
        $this->line('Dilewati (sudah privat/cocok): '.$skipped);
        $this->line('Tidak ditemukan di kedua disk: '.count($missing));
        $this->line('Konflik path poster/payment: '.count($conflicts));
        $this->line('Gagal salin/hash/referensi/penghapusan: '.count($failures));
        foreach ($successfulPaths as $path) $this->line("Berhasil: {$path}");
        foreach ($skippedPaths as $path) $this->line("Dilewati: {$path}");
        foreach ($missing as $path) $this->error("Tidak ditemukan: {$path}");
        foreach ($conflicts as $path) $this->warn("Konflik: {$path}");
        foreach ($failures as $message) $this->error($message);

        if (! $this->option('delete-public') && $verifiedPublicCopies !== []) {
            $this->warn('Salinan public dipertahankan. Opsi --delete-public hanya menghapusnya setelah semua file terverifikasi dan tanpa konflik.');
        }

        return $missing === [] && $conflicts === [] && $failures === [] ? self::SUCCESS : self::FAILURE;
    }

    private function copyAndVerify($source, string $sourcePath, $destination, string $destinationPath): bool
    {
        $stream = null;
        try {
            $sourceHash = $this->sha256($source, $sourcePath);
            if (! $sourceHash) return false;

            if ($destination->exists($destinationPath)) {
                $destinationHash = $this->sha256($destination, $destinationPath);
                return $destinationHash !== null && hash_equals($sourceHash, $destinationHash);
            }

            $stream = $source->readStream($sourcePath);
            if (! is_resource($stream)) return false;
            $written = $destination->writeStream($destinationPath, $stream);
            if (! $written) return false;
            $destinationHash = $this->sha256($destination, $destinationPath);
            return $destinationHash !== null && hash_equals($sourceHash, $destinationHash);
        } catch (Throwable) {
            return false;
        } finally {
            if (is_resource($stream)) fclose($stream);
        }
    }

    private function sha256($disk, string $path): ?string
    {
        $stream = null;
        try {
            $stream = $disk->readStream($path);
            if (! is_resource($stream)) return null;
            $context = hash_init('sha256');
            if (hash_update_stream($context, $stream) === false) return null;
            return hash_final($context);
        } catch (Throwable) {
            return null;
        } finally {
            if (is_resource($stream)) fclose($stream);
        }
    }

    private function privatePathFor(string $path): string
    {
        return 'payment-media/legacy/'.hash('sha256', $path).'-'.basename($path);
    }

    private function isSafeRelativePath(string $path): bool
    {
        return $path !== ''
            && ! str_starts_with($path, '/')
            && ! str_contains($path, "\0")
            && ! str_contains($path, '\\')
            && ! in_array('..', explode('/', $path), true)
            && ! in_array('.', explode('/', $path), true);
    }
}
