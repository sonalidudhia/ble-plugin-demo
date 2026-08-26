<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Camera\PhotoCancelled;
use Native\Mobile\Events\Camera\PhotoTaken;
use Native\Mobile\Facades\Camera;

#[Layout('layouts.app')]
class CameraTest extends Component
{
    public $logs = [];

    public ?string $lastPath = null;

    public function mount(): void
    {
        $this->addLog('📸 Camera path-accessibility test ready (Issue #8)', 'info');
    }

    public function takePhoto(): void
    {
        try {
            Camera::getPhoto();
            $this->addLog('📸 Camera launched, waiting for capture...', 'info');
        } catch (\Exception $e) {
            $this->addLog('❌ Failed to launch camera: '.$e->getMessage(), 'error');
        }
    }

    #[OnNative(PhotoTaken::class)]
    public function handlePhotoTaken(string $path, ?string $mimeType = null, ?string $id = null): void
    {
        $this->lastPath = $path;
        $this->addLog("📥 PhotoTaken event received. path={$path}", 'info');

        // This is the exact check from GitHub issue #8.
        $exists = file_exists($path);
        $isDir = is_dir(dirname($path));

        $this->addLog('file_exists($path) => '.($exists ? 'true' : 'false'), $exists ? 'success' : 'error');
        $this->addLog('is_dir(dirname($path)) => '.($isDir ? 'true' : 'false'), $isDir ? 'success' : 'error');

        if (str_contains($path, '/cache/')) {
            $this->addLog('⚠️ Path is inside the private cache/ directory — the bug is still present!', 'error');
        } else {
            $this->addLog('✅ Path is outside cache/ (e.g. files/Camera/) — fix looks applied', 'success');
        }

        if (! $exists) {
            $this->addLog('🛑 Stopping here — file_get_contents() would fail on this path.', 'error');

            return;
        }

        try {
            $contents = file_get_contents($path);
            $bytes = strlen($contents);
            $this->addLog("✅ file_get_contents() succeeded, {$bytes} bytes read", 'success');

            $stored = 'camera-test/'.basename($path);
            Storage::disk('local')->put($stored, $contents);
            $this->addLog("✅ Storage::put() succeeded -> storage/app/private/{$stored}", 'success');
        } catch (\Throwable $e) {
            $this->addLog('❌ Error reading/storing file: '.$e->getMessage(), 'error');
        }
    }

    #[OnNative(PhotoCancelled::class)]
    public function handlePhotoCancelled(): void
    {
        $this->addLog('⚠️ Photo capture cancelled', 'warning');
    }

    private function addLog(string $message, string $type = 'info'): void
    {
        $this->logs[] = [
            'time' => now()->format('H:i:s'),
            'message' => $message,
            'type' => $type,
        ];
    }

    public function render()
    {
        return view('livewire.camera-test');
    }
}
