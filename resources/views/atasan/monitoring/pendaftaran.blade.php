<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\monitoring\pendaftaran.blade.php -->
<div class="tab-pane fade" id="pendaftaran-content" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-list me-2 text-primary"></i>Data Pendaftaran</h5>
        <div class="badge bg-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $pendaftaran->total() }} Pendaftaran
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pendaftar</th>
                    <th>Email</th>
                    <th>No Telepon</th>
                    <th>Kursus</th>
                    <th>Paket</th>
                    <th>Level</th>
                    <th>Sistem Belajar</th>
                    <th>Harga</th>
                    <th>Tgl Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaran as $index => $p)
                <tr>
                    <td>{{ $pendaftaran->firstItem() + $index }}</td>
                    <td>
                        <strong>{{ $p->user->name ?? '-' }}</strong>
                    </td>
                    <td>
                        <small>{{ $p->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <small>{{ $p->user->no_telepon ?? '-' }}</small>
                    </td>
                    <td>
                        @if($p->paketKursus && $p->paketKursus->kursus)
                            <span class="badge bg-info">
                                {{ $p->paketKursus->kursus->nama_kursus }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $p->paketKursus->jenis_paket ?? '-' }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ $p->paketKursus->level ?? '-' }}
                        </span>
                    </td>
                    <td>
                        @if($p->paketKursus && $p->paketKursus->sistemBelajar)
                            <span class="badge bg-secondary">
                                {{ $p->paketKursus->sistemBelajar->jenis }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-bold text-success">
                        Rp {{ number_format($p->paketKursus->harga ?? 0, 0, ',', '.') }}
                    </td>
                    <td>
                        <small>{{ $p->created_at->format('d M Y H:i') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        Belum ada data pendaftaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            Menampilkan {{ $pendaftaran->firstItem() ?? 0 }} - {{ $pendaftaran->lastItem() ?? 0 }} dari {{ $pendaftaran->total() }} data
        </div>
        <div>
            {{ $pendaftaran->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="alert alert-info mt-3" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Keterangan:</strong> Semua data pendaftaran yang tampil adalah siswa yang sudah melakukan pembayaran dan diterima.
    </div>
</div>