# BLE Plugin Demo

A demo Laravel NativePHP mobile application showcasing the [`sonalidudhia/nativephp-ble-tracking`](https://packagist.org/packages/sonalidudhia/nativephp-ble-tracking) plugin — a first-party BLE (Bluetooth Low Energy) plugin for NativePHP Mobile.

## What This Demonstrates

- **BLE device scanning** — start/stop scanning for nearby Bluetooth Low Energy devices
- **Real-time RSSI tracking** — signal strength updated live every 3 seconds via Livewire polling
- **Proximity detection** — classifies devices as _Very Close_, _Nearby_, or _Far_ based on RSSI signal strength
- **Nearest device highlight** — always surfaces the closest detected device at the top
- **Event log** — timestamped activity feed for all BLE lifecycle events
- **`DeviceDiscovered` & `DeviceConnected` events** — handled in a Livewire component via the `#[OnNative]` attribute

## Tech Stack

| Package                             | Version |
| ----------------------------------- | ------- |
| PHP                                 | 8.4     |
| Laravel                             | 12      |
| Livewire                            | 4       |
| NativePHP Mobile                    | 3.x     |
| sonalidudhia/nativephp-ble-tracking | ^1.0    |
| Tailwind CSS                        | 4       |

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

The app is served by [Laravel Herd](https://herd.laravel.com). Once set up, open `https://ble-plugin-demo.test` in your browser, or run it as a native iOS/Android app via NativePHP Mobile.

## Plugin Integration

Install the BLE tracking plugin via Composer:

```bash
composer require sonalidudhia/nativephp-ble-tracking
```

Register it in `app/Providers/NativeServiceProvider.php` via the `plugins()` method:

```php
public function plugins(): array
{
    return [
        \NativePHP\BLETracking\BLETrackingServiceProvider::class,
    ];
}
```

## Usage

The Livewire component at `app/Http/Livewire/BleDashboard.php` demonstrates the full BLE workflow.

**Start/stop scanning** using the `BLETracking` facade:

```php
use NativePHP\BLETracking\Facades\BLETracking;

// Start scanning
BLETracking::startScanning();

// Stop scanning
BLETracking::stopScanning();
```

**Listen for native BLE events** using the `#[OnNative]` attribute:

```php
use Native\Mobile\Attributes\OnNative;
use NativePHP\BLETracking\Events\DeviceDiscovered;
use NativePHP\BLETracking\Events\DeviceConnected;

#[OnNative(DeviceDiscovered::class)]
public function handleDeviceDiscovered(
    string $deviceId,
    string $deviceName,
    int $rssi,
    string $timestamp
): void {
    // Called every time a BLE device is discovered nearby
}

#[OnNative(DeviceConnected::class)]
public function handleDeviceConnected(
    string $deviceId,
    string $deviceName,
    string $timestamp
): void {
    // Called when a BLE device connects
}
```

**Proximity classification** is based on RSSI signal strength:

| RSSI       | Proximity  |
| ---------- | ---------- |
| >= -60 dBm | Very Close |
| >= -75 dBm | Nearby     |
| < -75 dBm  | Far        |

## Project Structure

```
app/
  Http/
    Livewire/
      BleDashboard.php        # Main BLE dashboard component
  Providers/
    NativeServiceProvider.php # BLE plugin registration
resources/
  views/
    livewire/
      ble-dashboard.blade.php # Dashboard UI
routes/
  web.php                     # Single route → BleDashboard
```

## Related

- [sonalidudhia/nativephp-ble-tracking](https://packagist.org/packages/sonalidudhia/nativephp-ble-tracking) — the BLE plugin on Packagist
- [NativePHP Mobile](https://nativephp.com) — build native iOS & Android apps with Laravel
- [Livewire](https://livewire.laravel.com) — full-stack reactive components for Laravel
