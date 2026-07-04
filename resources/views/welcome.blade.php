<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental iPhone Simpel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-slate-800 p-8 rounded-2xl shadow-xl border border-slate-700">
        <h1 class="text-3xl font-extrabold text-center text-amber-400 mb-6">iRent - Dashboard Sewa iPhone</h1>

        <form action="/" method="GET" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-300">Pilih Model iPhone:</label>
                <select name="device" class="w-full p-3 bg-slate-700 rounded-lg border border-slate-600 text-white" required>
                    <option value="">-- Pilih Device --</option>
                    @foreach($iphones as $key => $item)
                        <option value="{{ $key }}" {{ $selectedDevice == $key ? 'selected' : '' }}>
                            {{ $item['name'] }} (Rp {{ number_format($item['price'], 0, ',', '.') }}/hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-slate-300">Durasi Sewa (Hari):</label>
                <input type="number" name="days" min="1" value="{{ $days }}" class="w-full p-3 bg-slate-700 rounded-lg border border-slate-600 text-white" required>
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-3 rounded-lg transition">
                Hitung Total Biaya
            </button>
        </form>

        @if($totalPrice > 0)
            <div class="mt-6 p-4 bg-slate-700/50 border border-amber-500/30 rounded-xl text-center">
                <p class="text-sm text-slate-400">Estimasi Biaya Sewa untuk <span class="text-white font-semibold">{{ $deviceName }}</span> selama <span class="text-white font-semibold">{{ $days }} hari</span>:</p>
                <p class="text-2xl font-black text-amber-400 mt-1">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
            </div>
        @endif
    </div>
</body>
</html>