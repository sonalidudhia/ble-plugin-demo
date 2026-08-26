<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 p-4" wire:poll.3s>
    <div class="max-w-5xl mx-auto space-y-6">

        <!-- 🔥 PLUGIN HEADER -->
        <div class="bg-white rounded-3xl shadow-xl p-6 border border-blue-100">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-3xl">📡</span>
                </div>
                <div class="flex-1">
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        BLE Scanner
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Real-time Bluetooth Low Energy device discovery
                    </p>
                </div>

            </div>

            <a href="{{ route('camera.test') }}" wire:navigate
               class="mb-4 w-full flex items-center justify-center gap-2 px-4 py-4 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-lg font-semibold shadow-lg active:scale-95 transition">
                <span class="text-2xl">📸</span>
                <span>Open Camera Test</span>
            </a>

            <!-- Features Grid -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-xs">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-3 rounded-xl text-center border border-blue-200">
                    <div class="text-xl mb-1">📡</div>
                    <div class="font-semibold text-blue-800">Device Scan</div>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-3 rounded-xl text-center border border-green-200">
                    <div class="text-xl mb-1">📶</div>
                    <div class="font-semibold text-green-800">RSSI Tracking</div>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-3 rounded-xl text-center border border-purple-200">
                    <div class="text-xl mb-1">⚡</div>
                    <div class="font-semibold text-purple-800">Live Events</div>
                </div>
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-3 rounded-xl text-center border border-yellow-200">
                    <div class="text-xl mb-1">🆔</div>
                    <div class="font-semibold text-yellow-800">Device ID</div>
                </div>
                <div class="bg-gradient-to-br from-pink-50 to-pink-100 p-3 rounded-xl text-center border border-pink-200">
                    <div class="text-xl mb-1">📊</div>
                    <div class="font-semibold text-pink-800">Live Updates</div>
                </div>
            </div>
        </div>

        @if(!$hasStarted)
            <!-- 🚀 START SCREEN -->
            <div class="bg-white rounded-3xl shadow-2xl p-12 flex flex-col items-center text-center gap-6 border border-blue-100">
                <div class="relative">
                    <div class="absolute inset-0 bg-blue-400 rounded-full blur-2xl opacity-20 animate-pulse"></div>
                    <div class="relative text-8xl">📡</div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-3">Ready to Discover</h2>
                    <p class="text-gray-500 text-lg max-w-md">
                        Tap below to start scanning for nearby Bluetooth Low Energy devices
                    </p>
                </div>
                <button
                    wire:click="startScanning"
                    wire:loading.attr="disabled"
                    wire:target="startScanning"
                    class="relative overflow-hidden bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-10 py-4 rounded-2xl text-xl font-bold shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-200 disabled:opacity-60 disabled:transform-none">
                    <span wire:loading.remove wire:target="startScanning" class="flex items-center gap-3">
                        <span>🔍</span>
                        <span>Start Scanning</span>
                    </span>
                    <span wire:loading wire:target="startScanning" class="flex items-center gap-3">
                        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Initializing...</span>
                    </span>
                </button>
                <div class="flex items-center gap-2 text-sm text-gray-400 bg-gray-50 px-4 py-2 rounded-full">
                    <span>💡</span>
                    <span>Make sure Bluetooth is enabled on your device</span>
                </div>
            </div>
        @else

            <!-- 📡 BLE DEVICES (MAIN SECTION) -->
            <div class="bg-white rounded-3xl shadow-xl p-6 border border-blue-100">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                            <span>📱</span>
                            <span>Nearby Devices</span>
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Found {{ count($discoveredDevices) }} {{ count($discoveredDevices) === 1 ? 'device' : 'devices' }}
                            @if($isScanning)
                                <span class="inline-flex items-center gap-1 ml-2">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                                    </span>
                                    <span class="text-blue-600 font-medium">Scanning...</span>
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="flex gap-2">
                        @if($isScanning)
                            <button wire:click="stopScanning"
                                class="bg-red-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 shadow-md hover:shadow-lg transition-all">
                                <span class="flex items-center gap-2">
                                    <span>⏹</span>
                                    <span>Stop</span>
                                </span>
                            </button>
                        @else
                            <button wire:click="startScanning"
                                class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:shadow-lg transition-all">
                                <span class="flex items-center gap-2">
                                    <span>🔍</span>
                                    <span>Scan</span>
                                </span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Nearest Device Highlight -->
                @if($this->getNearestDevice())
                    @php $nearest = $this->getNearestDevice(); @endphp
                    <div class="relative overflow-hidden bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-2xl px-5 py-4 mb-4 shadow-md">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-green-200 rounded-full blur-3xl opacity-30 -mr-16 -mt-16"></div>
                        <div class="relative flex items-center gap-4">
                            <div class="text-4xl">📍</div>
                            <div class="flex-1">
                                <div class="text-xs font-bold uppercase tracking-wider text-green-700 mb-1">
                                    Closest Device
                                </div>
                                <div class="font-bold text-xl text-gray-800">{{ $nearest['name'] }}</div>
                                <div class="flex items-center gap-3 mt-1 text-sm">
                                    <span class="font-semibold text-gray-700">{{ $nearest['rssi'] }} dBm</span>
                                    @if(!empty($nearest['proximity']))
                                        <span class="px-3 py-1 rounded-full font-semibold text-xs
                                            {{ $nearest['proximity'] === 'Very Close' ? 'bg-green-500 text-white' : '' }}
                                            {{ $nearest['proximity'] === 'Nearby'     ? 'bg-yellow-500 text-white' : '' }}
                                            {{ $nearest['proximity'] === 'Far'        ? 'bg-red-500 text-white'   : '' }}
                                        ">
                                            {{ $nearest['proximity'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Device List -->
                <div class="space-y-3">
                    @forelse($discoveredDevices as $device)
                        @php
                            $rssi = $device['rssi'];
                            $signalStrength = max(0, min(100, (100 + $rssi) * 1.5));
                            
                            if ($rssi > -50) {
                                $borderColor = 'border-green-300';
                                $bgColor = 'bg-green-50';
                                $signalColor = 'green';
                            } elseif ($rssi > -70) {
                                $borderColor = 'border-yellow-300';
                                $bgColor = 'bg-yellow-50';
                                $signalColor = 'yellow';
                            } else {
                                $borderColor = 'border-red-300';
                                $bgColor = 'bg-red-50';
                                $signalColor = 'red';
                            }
                        @endphp

                        <div class="border-2 {{ $borderColor }} {{ $bgColor }} rounded-2xl p-4 hover:shadow-md transition-all {{ ($device['connected'] ?? false) ? 'ring-2 ring-green-400' : '' }}">
                            <div class="flex justify-between items-start">
                                <!-- Device Info -->
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="font-bold text-lg text-gray-800">{{ $device['name'] }}</div>
                                        @if($device['connected'] ?? false)
                                            <span class="text-xs bg-green-500 text-white px-2.5 py-1 rounded-full font-semibold">
                                                ✓ Connected
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 font-mono mb-3">
                                        {{ Str::limit($device['id'], 36) }}
                                    </div>

                                    <!-- Signal Strength Bar -->
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-gray-600 font-medium">Signal Strength</span>
                                            <span class="font-bold text-{{ $signalColor }}-600">{{ $rssi }} dBm</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-gradient-to-r from-{{ $signalColor }}-400 to-{{ $signalColor }}-600 h-2.5 rounded-full transition-all duration-500" 
                                                 style="width: {{ $signalStrength }}%">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Proximity Badge -->
                                <div class="ml-4 text-right">
                                    @if(!empty($device['proximity']))
                                        <div class="px-3 py-2 rounded-xl font-bold text-sm
                                            {{ $device['proximity'] === 'Very Close' ? 'bg-green-500 text-white' : '' }}
                                            {{ $device['proximity'] === 'Nearby'     ? 'bg-yellow-500 text-white' : '' }}
                                            {{ $device['proximity'] === 'Far'        ? 'bg-red-500 text-white' : '' }}
                                        ">
                                            {{ $device['proximity'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🔍</div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">No Devices Found</h3>
                            <p class="text-gray-500">
                                @if($isScanning)
                                    Searching for nearby BLE devices...
                                @else
                                    Tap "Scan" to start discovering devices
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        @endif

        <!-- 📋 EVENT LOG -->
        <div class="bg-white rounded-3xl shadow-xl p-6 border border-blue-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <span>📋</span>
                    <span>Activity Log</span>
                </h2>
                @if(count($logs) > 0)
                    <button wire:click="$set('logs', [])" class="text-sm text-gray-500 hover:text-gray-700 font-medium">
                        Clear Log
                    </button>
                @endif
            </div>

            <div class="bg-gray-900 rounded-2xl p-4 max-h-80 overflow-y-auto">
                @forelse(array_reverse($logs) as $log)
                    <div class="font-mono text-sm py-1.5 {{ $loop->last ? '' : 'border-b border-gray-800' }}">
                        <span class="text-gray-500 text-xs">[{{ $log['time'] }}]</span>
                        <span class="ml-2 
                            {{ $log['type'] === 'success' ? 'text-green-400' : '' }}
                            {{ $log['type'] === 'error' ? 'text-red-400' : '' }}
                            {{ $log['type'] === 'info' ? 'text-blue-300' : '' }}
                            {{ $log['type'] === 'warning' ? 'text-yellow-400' : '' }}
                        ">
                            {{ $log['message'] }}
                        </span>
                    </div>
                @empty
                    <div class="text-gray-500 text-center py-8 text-sm">
                        <div class="text-3xl mb-2">📝</div>
                        <div>No activity yet</div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 💡 DEMO INFO FOOTER -->
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-200 rounded-3xl p-6">
            <div class="flex items-start gap-4">
                <div class="text-4xl">💡</div>
                <div class="flex-1">
                    <h3 class="font-bold text-xl text-purple-900 mb-3">About This Demo</h3>
                    <div class="grid md:grid-cols-2 gap-3 text-sm text-purple-800">
                        <div class="flex items-start gap-2">
                            <span class="text-purple-600">✓</span>
                            <span>Real-time BLE device scanning</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-purple-600">✓</span>
                            <span>Signal strength (RSSI) monitoring</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-purple-600">✓</span>
                            <span>Distance-based proximity detection</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-purple-600">✓</span>
                            <span>Live updates every 3 seconds</span>
                        </div>
                    </div>
                    <div class="mt-4 bg-white/60 rounded-xl p-3 text-xs text-purple-700">
                        <strong class="text-purple-900">Production Ready:</strong> This plugin powers live tracking systems. 
                        Perfect for proximity-based check-in, asset tracking, attendance monitoring, and IoT applications.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>