<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0 text-dark">
            {{ __('Konfirmasi Pemesanan') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">🚍 Detail Perjalanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12 text-center pb-3 border-bottom">
                                <h4 class="fw-bold">{{ $schedule->route->origin }} <span class="text-muted mx-2">➝</span> {{ $schedule->route->destination }}</h4>
                                <span class="badge bg-info text-dark">{{ $schedule->bus->name }} ({{ ucfirst($schedule->bus->class) }})</span>
                            </div>

                            <div class="col-md-6 mt-4">
                                <label class="text-muted small">Jadwal Keberangkatan</label>
                                <p class="fw-bold fs-5">
                                    {{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('l, d F Y') }}
                                </p>
                            </div>
                            <div class="col-md-6 mt-4 text-md-end">
                                <label class="text-muted small">Jam</label>
                                <p class="fw-bold fs-5 text-primary">
                                    {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Rincian Pembayaran</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Harga Tiket</span>
                            <span>Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Biaya Admin</span>
                            <span>Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">Total Bayar</span>
                            <span class="fw-bold fs-5 text-success">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                        </div>

                        <form action="{{ route('orders.store', $schedule->id) }}" method="POST">
                            @csrf
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                    ✅ Konfirmasi & Booking Sekarang
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    Batal
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>