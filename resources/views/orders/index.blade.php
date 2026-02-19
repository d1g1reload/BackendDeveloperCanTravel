<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-0 text-dark">
                {{ __('Riwayat Pemesanan Tiket') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                + Pesan Tiket Baru
            </a>
        </div>
    </x-slot>

    <div class="container py-4">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="ps-4 py-3">Kode Booking</th>
                                <th>Info Perjalanan</th>
                                <th>Jadwal Berangkat</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-primary">#{{ $booking->booking_code }}</span>
                                    <div class="small text-muted">{{ $booking->created_at->format('d M Y') }}</div>
                                </td>

                                <td>
                                    <div class="fw-bold">{{ $booking->schedule->bus->name }}</div>
                                    <div class="small text-muted">
                                        {{ $booking->schedule->route->origin }} ➝ {{ $booking->schedule->route->destination }}
                                    </div>
                                </td>

                                <td>
                                    <div>{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y') }}</div>
                                    <div class="text-primary fw-bold">
                                        {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($booking->status) {
                                            'paid' => 'bg-success',
                                            'pending' => 'bg-warning text-dark',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                        $statusLabel = match($booking->status) {
                                            'paid' => 'Lunas',
                                            'pending' => 'Menunggu Pembayaran',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($booking->status),
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill px-3 py-2">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-secondary btn-sm" title="Cetak Tiket">
                                        🖨️ Cetak
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="mb-3 text-muted" style="font-size: 3rem;">🎫</div>
                                    <h5 class="fw-bold">Belum ada riwayat pemesanan</h5>
                                    <p class="text-muted">Anda belum pernah memesan tiket bus.</p>
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-2">
                                        Cari Jadwal Sekarang
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer bg-white py-3">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>