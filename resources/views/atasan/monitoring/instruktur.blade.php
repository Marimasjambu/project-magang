<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\monitoring\instruktur.blade.php -->
<div class="tab-pane fade" id="instruktur-content" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Data Instruktur</h5>
        <div class="badge bg-primary shadow-sm" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $instruktur->total() }} Instruktur
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 5%;">No</th>
                            <th style="width: 30%;">Nama</th>
                            <th style="width: 20%;">No Telepon</th>
                            <th style="width: 30%;">Keahlian</th>
                            <th class="text-center" style="width: 15%;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instruktur as $index => $i)
                            <tr>
                                <td class="text-center">{{ $instruktur->firstItem() + $index }}</td>
                                <td><strong>{{ $i->nama }}</strong></td>
                                <td>{{ $i->no_hp ?? '-' }}</td>
                                <td>
                                    @if ($i->kursus->count() > 0)
                                        {{ $i->kursus->pluck('nama_kursus')->join(', ') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $status = strtolower($i->status ?? 'aktif');
                                        $badgeClass = match ($status) {
                                            'aktif' => 'bg-success',
                                            'cuti' => 'bg-warning text-dark',
                                            'berhenti', 'non-aktif', 'nonaktif' => 'bg-secondary',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    Belum ada data instruktur
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination Info & Links -->
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            Menampilkan {{ $instruktur->firstItem() ?? 0 }} - {{ $instruktur->lastItem() ?? 0 }} dari
            {{ $instruktur->total() }} data
        </div>
        <div>
            {{ $instruktur->fragment('instruktur-content')->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
