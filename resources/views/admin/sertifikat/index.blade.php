@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow rounded-3">
        <div class="page-title d-flex justify-content-between align-items-center">
            <h1 class="h4 mb-0 d-flex align-items-center">
                <i class="fas fa-certificate"></i>Daftar Sertifikat
            </h1>
            <a href="{{ route('admin.sertifikat.create') }}" class="btn btn-light shadow-sm header-btn">
                <i class="fas fa-plus me-1"></i> Tambah Sertifikat
            </a>
        </div>

        <form method="GET" action="{{ route('admin.sertifikat.index') }}" id="filterForm">
            <div class="row mb-3">
                <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <input
                        type="text"
                        name="q"
                        id="searchInput"
                        class="form-control"
                        style="max-width: 320px;"
                        placeholder="Cari nama siswa atau NIS..."
                        value="{{ request('q','') }}"
                    >
                    <select name="status" id="statusFilter" class="form-select" style="max-width: 180px;">
                        <option value="">Semua Status</option>
                        <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
                        <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                        <option value="dihubungi" {{ request('status')=='dihubungi'?'selected':'' }}>Dihubungi</option>
                        <option value="sudah diambil" {{ request('status')=='sudah diambil'?'selected':'' }}>Sudah Diambil</option>
                    </select>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-head-blue">
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kursus</th>
                        <th>Jenis Paket</th>
                        <th>No Hp</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sertifikats as $sertifikat)
                        <tr>
                            <td class="fw-semibold">{{ $sertifikat->siswa? $sertifikat->siswa->nis : '-' }}</td>
                            <td>{{ $sertifikat->siswa && $sertifikat->siswa->pendaftaran? $sertifikat->siswa->pendaftaran->nama : '-' }}</td>
                            <td>{{ $sertifikat->siswa && $sertifikat->siswa->pendaftaran? $sertifikat->siswa->pendaftaran->kursus->nama_kursus : '-' }}</td>
                            <td>{{ $sertifikat->siswa && $sertifikat->siswa->pendaftaran? $sertifikat->siswa->pendaftaran->paket->jenis_paket : '-' }}</td>
                            <td>{{ $sertifikat->siswa && $sertifikat->siswa->pendaftaran? $sertifikat->siswa->pendaftaran->no_hp : '-' }}</td>
                            <td>
                                @if ($sertifikat->status == 'diproses')
                                    <span class="badge rounded-pill bg-warning text-dark px-3">Diproses</span>
                                @elseif($sertifikat->status == 'selesai')
                                    <span class="badge rounded-pill bg-success px-3">Selesai</span>
                                @elseif($sertifikat->status == 'dihubungi')
                                    <span class="badge rounded-pill bg-info text-dark px-3">Dihubungi</span>
                                @elseif($sertifikat->status == 'sudah diambil')
                                    <span class="badge rounded-pill bg-secondary px-3">Sudah Diambil</span>
                                @else
                                    <span class="badge rounded-pill bg-light text-dark px-3">{{ ucfirst($sertifikat->status) }}</span>
                                @endif
                            </td>
                            <td class="d-flex justify-content-start gap-2">
                                <a href="{{ route('admin.sertifikat.show', $sertifikat->id_sertifikat) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.sertifikat.edit', $sertifikat->id_sertifikat) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada sertifikat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $sertifikats->count() }} dari {{ $sertifikats->total() }} data
            </div>
            <div>
                {{ $sertifikats->appends(['q'=>request('q'),'status'=>request('status')])->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <script>
        // Submit filter saat change + submit pencarian dengan debounce
        const form = document.getElementById('filterForm');
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        let t;
        searchInput.addEventListener('input', function(){
            clearTimeout(t);
            t = setTimeout(() => form.submit(), 300);
        });
        statusFilter.addEventListener('change', () => form.submit());
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session('success') }}' });
        </script>
    @endif
@endsection

@push('styles')
<style>
    /* Header biru + tombol rata kanan */
    .page-title {
        background: linear-gradient(90deg, #4e73df 0%, #2f4fd6 100%);
        color: #fff;
        border-radius: 12px;
        padding: .85rem 1.25rem;
        box-shadow: 0 4px 12px rgba(78,115,223,.15);
        margin-bottom: 1.25rem;
    }
    .header-btn {
        border: 0;
        border-radius: 10px;
        font-weight: 600;
    }

    /* Header tabel biru + border tebal */
    .table-head-blue th {
        background-color: #4e73df;
        color: #fff;
        border-color: #3e5ec9 !important;
        font-weight: 600;
    }
    .table { border-collapse: separate !important; border-spacing: 0; }
    .table thead th { border-bottom: 3px solid #3e5ec9 !important; }
    .table tbody td { border-bottom: 2px solid #e6e9f2; }
    .table thead th + th, .table tbody td + td { border-left: 2px solid #e6e9f2; }
    .table tbody tr:hover { background-color: #f8f9fc; }
</style>
@endpush
