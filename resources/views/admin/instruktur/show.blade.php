@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i>Detail Instruktur
                </h4>
            </div>

            <div class="card-body">
                {{-- Informasi Utama --}}
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="text-center">
                            @php
                                $defaultFoto = asset('assets/images/undraw_profile_2.svg');
                            @endphp
                            @php
                                $foto = $instruktur->user && $instruktur->user->profile_photo
                                    ? $instruktur->user->profile_photo
                                    : ($instruktur->foto ?? null);
                                $hasPhoto = $foto && !empty($foto);
                                $fotoUrl = $hasPhoto ? asset('uploads/instruktur/' . $foto) : $defaultFoto;
                            @endphp
                            <img src="{{ $fotoUrl }}" alt="Foto Instruktur" class="img-fluid rounded shadow-sm"
                                style="max-height: 250px; object-fit: cover;"
                                onerror="this.onerror=null;this.src='{{ $defaultFoto }}';">
                            @if (!$hasPhoto)
                                <p class="text-muted small mt-2">
                                    <i class="fas fa-info-circle"></i> Instruktur belum upload foto
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th style="width: 180px;" class="text-muted">
                                            <i class="fas fa-user me-2"></i>Nama
                                        </th>
                                        <td class="fw-bold">{{ $instruktur->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">
                                            <i class="fas fa-venus-mars me-2"></i>Jenis Kelamin
                                        </th>
                                        <td>{{ $instruktur->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </th>
                                        <td>{{ $instruktur->email }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">
                                            <i class="fas fa-phone me-2"></i>No HP
                                        </th>
                                        <td>{{ $instruktur->no_hp }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted align-top">
                                            <i class="fas fa-book me-2"></i>Keahlian
                                        </th>
                                        <td>
                                            @php $names = $instruktur->kursus->pluck('nama_kursus'); @endphp
                                            @if ($names->isEmpty())
                                                <span class="text-muted">-</span>
                                            @else
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($names as $nm)
                                                        <span class="badge bg-success">{{ $nm }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">
                                            <i class="fas fa-info-circle me-2"></i>Status
                                        </th>
                                        <td>
                                            @if ($instruktur->status === 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @elseif ($instruktur->status === 'cuti')
                                                <span class="badge bg-warning">Cuti</span>
                                            @else
                                                <span class="badge bg-danger">Berhenti</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between mb-4">
                    <a href="{{ route('admin.instruktur.index') }}" class="btn btn-secondary shadow-sm">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <div>
                        <a href="{{ route('admin.instruktur.edit', $instruktur) }}" class="btn btn-warning shadow-sm me-2">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <form action="{{ route('admin.instruktur.destroy', $instruktur) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger shadow-sm">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Daftar Siswa Bimbingan --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-users me-2"></i>Daftar Siswa Bimbingan
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0 align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="min-width: 120px;">NIS</th>
                                        <th style="min-width: 180px;">Nama</th>
                                        <th style="min-width: 200px;">Email</th>
                                        <th style="min-width: 120px;">No HP</th>
                                        <th style="min-width: 100px;">Status</th>
                                        <th style="min-width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($instruktur->siswa->where('status', 'aktif') as $s)
                                        <tr>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ $s->nis }}</span>
                                            </td>
                                            <td class="fw-bold">{{ $s->pendaftaran->nama ?? '-' }}</td>
                                            <td>{{ $s->pendaftaran->email ?? '-' }}</td>
                                            <td>{{ $s->pendaftaran->no_hp ?? '-' }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ ucfirst($s->status) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.siswa.show', $s->id_siswa) }}"
                                                    class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                                Belum ada siswa aktif yang ditugaskan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .table {
            font-size: 0.875rem;
            border: 2px solid #dee2e6 !important;
        }

        .table thead th {
            border: 2px solid #dee2e6 !important;
            font-weight: 600;
        }

        .table tbody tr {
            border: 2px solid #dee2e6 !important;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fc;
        }

        .table td,
        .table th {
            border: 2px solid #dee2e6 !important;
            padding: 0.75rem;
        }

        .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
        }

        .gap-1 {
            gap: 0.25rem;
        }

        .card {
            border-radius: 12px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1cc88a',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif
@endpush
