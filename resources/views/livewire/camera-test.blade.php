<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 p-4">
    <div class="max-w-3xl mx-auto space-y-6">

        <div class="bg-white rounded-3xl shadow-xl p-6 border border-blue-100">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-3xl">📸</span>
                </div>
                <div class="flex-1">
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Camera Path Test
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Verifies the fix for Issue #8 (inaccessible Android cache path)
                    </p>
                </div>

            </div>

            <a href="{{ route('ble.dashboard') }}" wire:navigate
               class="mb-4 w-full flex items-center justify-center gap-2 px-4 py-4 rounded-2xl bg-white border-2 border-blue-200 text-blue-700 text-lg font-semibold shadow active:scale-95 transition">
                <span class="text-2xl">📡</span>
                <span>Back to BLE Scanner</span>
            </a>

            <button
                wire:click="takePhoto"
                wire:loading.attr="disabled"
                wire:target="takePhoto"
                class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-8 py-4 rounded-2xl text-xl font-bold shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-200 disabled:opacity-60 disabled:transform-none">
                📸 Take Photo
            </button>

            @if($lastPath)
                <div class="mt-4 bg-gray-50 rounded-xl p-3 text-xs font-mono break-all text-gray-700">
                    {{ $lastPath }}
                </div>
            @endif
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6 border border-blue-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <span>📋</span>
                    <span>Diagnostic Log</span>
                </h2>
                @if(count($logs) > 0)
                    <button wire:click="$set('logs', [])" class="text-sm text-gray-500 hover:text-gray-700 font-medium">
                        Clear Log
                    </button>
                @endif
            </div>

            <div class="bg-gray-900 rounded-2xl p-4 max-h-96 overflow-y-auto">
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
                        <div>No activity yet — tap "Take Photo" above</div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="text-center">
            <a href="/" class="text-sm text-gray-500 hover:text-gray-700">← Back to BLE Scanner</a>
        </div>

    </div>
</div>
