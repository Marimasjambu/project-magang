@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-users me-2"></i>Data Pendaftar Kursus
                </h4>
            </div>

            <div class="card-body">
                {{-- Filter & Actions --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('admin.pendaftaran.pendaftarIndex') }}" id="filterForm">
                            <label class="form-label fw-bold">
                                <i class="fas fa-filter me-1"></i>Filter Kursus
                            </label>
                            <select name="kursus_id" class="form-select shadow-sm" id="kursusFilter">
                                <option value="">-- Semua Kursus --</option>
                                @foreach ($kursusList as $k)
                                    <option value="{{ $k->id_kursus }}"
                                        {{ request('kursus_id') == $k->id_kursus ? 'selected' : '' }}>
                                        {{ $k->nama_kursus }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('admin.pendaftaran') }}" class="btn btn-outline-secondary shadow-sm mt-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Kursus
                        </a>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle" id="pendaftarTable">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="min-width: 50px;">No</th>
                                <th style="min-width: 150px;">Nama</th>
                                <th style="min-width: 150px;">Email</th>
                                <th style="min-width: 120px;">No HP</th>
                                <th style="min-width: 120px;">Tanggal Lahir</th>
                                <th style="min-width: 200px;">Alamat</th>
                                <th style="min-width: 150px;">Kursus</th>
                                <th style="min-width: 100px;">Jenis Paket</th>
                                <th style="min-width: 80px;">Jml Pertemuan</th>
                                <th style="min-width: 120px;">Tanggal Mulai</th>
                                <th style="min-width: 150px;">Hari</th>
                                <th style="min-width: 80px;">Jam</th>
                                <th style="min-width: 120px;">Fasilitas</th>
                                <th style="min-width: 120px;">Metode Bayar</th>
                                <th style="min-width: 100px;">Jml Cicilan</th>
                                <th style="min-width: 120px;">Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftarans as $index => $p)
                                @php
                                    $hari = is_array($p->hari) ? $p->hari : (json_decode($p->hari, true) ?: []);
                                    $fasilitas = is_array($p->fasilitas) ? $p->fasilitas : (json_decode($p->fasilitas, true) ?: []);
                                    $jamFormatted = $p->jam ? \Carbon\Carbon::createFromFormat('H:i:s', $p->jam)->format('H:i') : '-';
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $pendaftarans->firstItem() + $index }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td>{{ $p->no_hp }}</td>
                                    <td class="text-center">{{ optional($p->tanggal_lahir)->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $p->alamat ?? '-' }}</td>
                                    <td>{{ $p->kursus->nama_kursus ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $p->paket->jenis_paket ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">{{ $p->jumlah_pertemuan ?? '-' }}</td>
                                    <td class="text-center">{{ optional($p->tanggal_mulai)->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $hari ? implode(', ', $hari) : '-' }}</td>
                                    <td class="text-center">{{ $jamFormatted }}</td>
                                    <td>{{ is_array($fasilitas) ? implode(', ', $fasilitas) : ($fasilitas ?? '-') }}</td>
                                    <td class="text-center">
                                        @if($p->metode_pembayaran)
                                            <span class="badge {{ $p->metode_pembayaran == 'cash' ? 'bg-success' : 'bg-primary' }}">
                                                {{ ucfirst($p->metode_pembayaran) }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $p->jumlah_cicilan ?? '-' }}</td>
                                    <td class="text-center">
                                        @if($p->status_pembayaran)
                                            <span class="badge {{ $p->status_pembayaran == 'lunas' ? 'bg-success' : 'bg-warning' }}">
                                                {{ ucfirst($p->status_pembayaran) }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        Tidak ada data pendaftar
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Menampilkan {{ $pendaftarans->firstItem() ?? 0 }} - {{ $pendaftarans->lastItem() ?? 0 }}
                        dari {{ $pendaftarans->total() }} data
                    </div>
                    <div>
                        {{ $pendaftarans->links() }}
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
        }

        .table thead th {
            background: #4e73df;
            color: white;
            font-weight: 600;
            border: none;
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fc;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .table td {
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
        }

        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .card {
            border-radius: 12px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.getElementById('kursusFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>
@endpush