<?php

namespace App\Http\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Native\Mobile\Attributes\OnNative;
use NativePHP\BLETracking\Events\DeviceConnected;
use NativePHP\BLETracking\Events\DeviceDiscovered;
use NativePHP\BLETracking\Facades\BLETracking;

#[Layout('layouts.app')]
class BleDashboard extends Component
{
    public $discoveredDevices = [];

    public $isScanning = false;

    public bool $hasStarted = false;

    public $logs = [];

    public function mount(): void
    {
        $this->addLog('📡 BLE Scanner ready', 'info');
    }

    public function startScanning(): void
    {
        $this->hasStarted = true;

        try {
            $result = BLETracking::startScanning();

            if ($result['success'] ?? false) {
                $this->isScanning = true;
                $this->discoveredDevices = [];
                $this->addLog('📡 Scanning for BLE devices...', 'info');
            } else {
                $error = $result['error'] ?? 'Unknown error';
                $this->addLog('❌ Scan start failed: '.$error, 'error');
            }
        } catch (\Exception $e) {
            $this->addLog('❌ Scanning failed: '.$e->getMessage(), 'error');
        }
    }

    public function stopScanning(): void
    {
        try {
            BLETracking::stopScanning();
            $this->isScanning = false;
            $this->addLog('⏹️ Stopped scanning', 'info');
        } catch (\Exception $e) {
            $this->addLog('❌ Error: '.$e->getMessage(), 'error');
        }
    }

    #[OnNative(DeviceDiscovered::class)]
    public function handleDeviceDiscovered(
        string $deviceId = 'unknown',
        string $deviceName = '',
        int $rssi = 0,
        string $timestamp = ''
    ): void {
        $deviceName = $deviceName ?: 'Device '.substr($deviceId, 0, 6);

        if (isset($this->discoveredDevices[$deviceId])) {
            $this->discoveredDevices[$deviceId]['rssi'] = $rssi;
            $this->discoveredDevices[$deviceId]['last_seen'] = now();
            $this->discoveredDevices[$deviceId]['proximity'] = $this->getProximity($rssi);

            return;
        }

        $this->discoveredDevices[$deviceId] = [
            'id' => $deviceId,
            'name' => $deviceName,
            'rssi' => $rssi,
            'last_seen' => now(),
            'proximity' => $this->getProximity($rssi),
            'connected' => false,
        ];

        $proximity = $this->getProximity($rssi);
        $this->addLog("📡 {$deviceName} | {$rssi} dBm ({$proximity})", 'info');
    }

    #[OnNative(DeviceConnected::class)]
    public function handleDeviceConnected(
        string $deviceId = 'unknown',
        string $deviceName = '',
        string $timestamp = ''
    ): void {
        $deviceName = $deviceName ?: 'Device '.substr($deviceId, 0, 6);

        if (isset($this->discoveredDevices[$deviceId])) {
            $this->discoveredDevices[$deviceId]['connected'] = true;
        }

        // Retrieve last known RSSI from the discovery list, fallback to 0
        $rssi = $this->discoveredDevices[$deviceId]['rssi'] ?? 0;

        $this->addLog("🔗 Device connected: {$deviceName} ({$rssi} dBm)", 'info');
    }

    private function getProximity(int $rssi): string
    {
        if ($rssi >= -60) {
            return 'Very Close';
        }

        if ($rssi >= -75) {
            return 'Nearby';
        }

        return 'Far';
    }

    public function getNearestDevice(): ?array
    {
        if (empty($this->discoveredDevices)) {
            return null;
        }

        return collect($this->discoveredDevices)
            ->sortByDesc('rssi')
            ->first();
    }

    private function addLog(string $message, string $type = 'info'): void
    {
        $this->logs[] = [
            'message' => $message,
            'type' => $type,
            'time' => now()->format('H:i:s'),
        ];

        if (count($this->logs) > 20) {
            array_shift($this->logs);
        }
    }

    public function render(): mixed
    {
        return view('livewire.ble-dashboard');
    }
}
