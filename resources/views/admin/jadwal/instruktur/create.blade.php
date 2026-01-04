@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="page-header mb-3">
                    <div class="title-box">
                        <i class="fas fa-user-plus me-2"></i>Tambah Jadwal Instruktur
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.jadwal.instruktur.jadwal.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Instruktur</label>
                                <select name="instruktur_id" class="form-select" required>
                                    <option value="">-- pilih instruktur --</option>
                                    @foreach ($instrukturs as $i)
                                        <option value="{{ $i->id }}">{{ $i->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Siswa (belum punya instruktur)</label>
                                <select name="pendaftaran_id" class="form-select" required>
                                    <option value="">-- pilih siswa --</option>
                                    @forelse($siswaList as $s)
                                        <option value="{{ $s->pendaftaran_id }}">{{ $s->nama }} — {{ $s->email }}</option>
                                    @empty
                                        <option value="">(Semua siswa sudah punya instruktur)</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                                <a href="{{ route('admin.jadwal.instruktur') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .page-header{
            width:100%;
            display:flex;
            align-items:center;
            flex-wrap:wrap;
            gap:1rem;
            min-height:62px;
        }
        .breadcrumb-box,
        .title-box{
            background:linear-gradient(115deg,#5f7dff,#3d56d6);
            color:#fff;
            border-radius:999px;
            padding:.45rem 1.3rem;
            box-shadow:0 8px 18px rgba(63,85,214,.18);
            display:flex;
            align-items:center;
            gap:.45rem;
            white-space:nowrap;
        }
        .breadcrumb-box a{
            color:#fff;
            font-weight:600;
            text-decoration:none;
        }
        .breadcrumb-box a:hover{text-decoration:underline;}
        .title-box{
            font-size:1.45rem;
            font-weight:800;
            letter-spacing:.22px;
            margin-left:auto;
            margin-right:auto;
        }
        @media(max-width:576px){
            .page-header{
                justify-content:center;
            }
            .title-box{
                font-size:1.3rem;
            }
        }
    </style>
@endpush
