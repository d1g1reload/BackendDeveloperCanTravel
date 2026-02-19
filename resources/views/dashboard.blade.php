<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0 text-dark">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        
        <div class="alert alert-primary shadow-sm mb-4" role="alert">
            <h4 class="alert-heading">Halo, {{ Auth::user()->name }}! 👋</h4>
            <p class="mb-0">Selamat datang di PO CAN Travel. Mau pergi ke mana hari ini? Berikut adalah jadwal bus yang tersedia.</p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">🚍 Jadwal Keberangkatan</h5>
            </div>
            
            <div class="card-body">
                @if($schedules->isEmpty())
                    <div class="text-center py-5">
                        <p class="text-muted">Belum ada jadwal bus yang tersedia saat ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Armada Bus</th>
                                    <th>Rute Perjalanan</th>
                                    <th>Jadwal Berangkat</th>
                                    <th>Harga Tiket</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schedules as $schedule)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $schedule->bus->name }}</div>
                                        <small class="text-muted">{{ $schedule->bus->class }} Class</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span>{{ $schedule->route->origin }}</span>
                                            <span class="mx-2">➝</span>
                                            <span class="fw-bold">{{ $schedule->route->destination }}</span>
                                        </div>
                                        <small class="text-muted">{{ $schedule->route->estimated_duration_minutes }} Menit</small>
                                    </td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y') }}</div>
                                        <div class="fw-bold text-primary">
                                            {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success fs-6">
                                            Rp {{ number_format($schedule->price, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('orders.create', $schedule->id) }}" class="btn btn-primary btn-sm">
                                            Pesan Tiket
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>