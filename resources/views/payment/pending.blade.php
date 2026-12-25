@extends('layouts.app')

@section('title', 'Menunggu Pembayaran - '.config('app.name'))

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Header secure --}}
    <div class="flex items-center justify-center gap-2 text-emerald-600">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
        <span class="text-sm font-semibold">Pembayaran Aman via Duitku</span>
    </div>

    <div class="mt-4 text-center">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Menunggu Pembayaran</h1>
        <p class="mt-2 text-slate-500">Order <strong>#{{ $order->id }}</strong> — Total <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        {{-- Status --}}
        <div id="status-box" class="text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-1.5 text-sm font-semibold text-amber-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-amber-500"></span>
                Menunggu Pembayaran
            </span>
        </div>

        <p class="mt-4 text-center text-sm text-slate-500">Selesaikan pembayaran untuk mengaktifkan akses download (3 bulan).</p>

        {{-- Ringkasan pesanan --}}
        <ul class="mt-5 divide-y divide-slate-100 text-sm">
            @foreach ($order->items as $item)
                <li class="flex justify-between gap-2 py-2.5">
                    <span class="text-slate-600">{{ $item->course->code }} — {{ $item->course->name }}</span>
                    <span class="shrink-0 font-semibold text-slate-800">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
        <div class="mt-3 flex items-center justify-between border-t border-slate-200 pt-3">
            <span class="font-semibold text-slate-700">Total</span>
            <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        {{-- Tombol --}}
        <div class="mt-6 grid gap-3">
            @if ($order->payment_url)
                <a href="{{ $order->payment_url }}" target="_blank" rel="noopener"
                    class="flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white shadow-sm transition-all duration-300 hover:bg-blue-700">
                    Bayar Sekarang
                </a>
            @endif
            <button type="button" id="check-btn" onclick="checkStatus()"
                class="rounded-xl border border-slate-200 px-4 py-3 font-semibold text-slate-700 transition-all duration-300 hover:bg-slate-50">
                Cek Status Pembayaran
            </button>
        </div>

        <p class="mt-4 text-center text-xs text-slate-400">
            Jangan tutup halaman ini sampai pembayaran selesai. Setelah membayar, klik <strong>"Cek Status Pembayaran"</strong>.
        </p>
    </div>
</div>

@push('scripts')
<script>
function checkStatus() {
    const btn = document.getElementById('check-btn');
    btn.disabled = true;
    btn.textContent = 'Mengecek status...';

    fetch('{{ route('payment.check-status') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ order: {{ $order->id }} }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'paid') {
            window.location.href = '{{ route('payment.success', ['order' => $order->id]) }}';
        } else if (data.status === 'failed') {
            alert('Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
            btn.disabled = false;
            btn.textContent = 'Cek Status Pembayaran';
        } else {
            alert('Pembayaran masih pending. Silakan selesaikan pembayaran terlebih dahulu.');
            btn.disabled = false;
            btn.textContent = 'Cek Status Pembayaran';
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Cek Status Pembayaran';
    });
}
</script>
@endpush
@endsection
