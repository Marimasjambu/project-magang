<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\monitoring\siswa.blade.php -->
<div class="tab-pane fade show active" id="siswa-content" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold"><i class="fas fa-users me-2 text-primary"></i>Data Siswa</h5>
        <div class="badge bg-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $siswa->total() }} Siswa
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kursus</th>
                    <th>Jenis Paket</th>
                    <th>Sistem Belajar</th>
                    <th>Instruktur</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $index => $s)
                <tr>
                    <td>{{ $siswa->firstItem() + $index }}</td>
                    <td>
                        <strong>{{ $s->pendaftaran->nama ?? '-' }}</strong>
                    </td>
                    <td>
                        @if($s->pendaftaran && $s->pendaftaran->paket && $s->pendaftaran->paket->kursus)
                            <span class="badge bg-info">
                                {{ $s->pendaftaran->paket->kursus->nama_kursus }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        {{ $s->pendaftaran->paket->jenis_paket ?? '-' }}
                    </td>
                    <td>
                        @if($s->pendaftaran && $s->pendaftaran->paket && $s->pendaftaran->paket->sistemBelajar)
                            <span class="badge bg-secondary">
                                {{ $s->pendaftaran->paket->sistemBelajar->jenis }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($s->instruktur)
                            <span class="badge bg-success">
                                <i class="fas fa-user-tie me-1"></i>
                                {{ $s->instruktur->nama }}
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-user-clock me-1"></i>
                                Belum ditentukan
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $s->status == 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($s->status ?? 'aktif') }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        Belum ada data siswa
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links with Fragment -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            Menampilkan {{ $siswa->firstItem() ?? 0 }} - {{ $siswa->lastItem() ?? 0 }} dari {{ $siswa->total() }} data
        </div>
        <div>
            {{ $siswa->fragment('siswa-content')->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>