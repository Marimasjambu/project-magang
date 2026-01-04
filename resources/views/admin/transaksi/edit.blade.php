@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center">
                <i class="fas fa-money-check-alt me-2"></i> Edit Transaksi
            </h3>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-3">Jenis: <strong>{{ ucfirst($transaksi->jenis) }}</strong></p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="formTransaksi" action="{{ route('admin.transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $transaksi->tanggal) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" id="deskripsi" name="deskripsi" class="form-control"
                            value="{{ old('deskripsi', $transaksi->deskripsi ?: ($transaksi->barangs->first()->nama_barang ?? '') ) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nominal" class="form-label">Nominal</label>
                        <input type="number" id="nominal" name="nominal" class="form-control"
                            value="{{ old('nominal', $transaksi->nominal) }}" min="0" step="0.01" required>
                    </div>

                    @if ($transaksi->jenis === 'pengeluaran')
                        @php
                            $kategoriSaatIni = old('kategori', $transaksi->kategori);
                            $isKategoriLainnya = !in_array($kategoriSaatIni, $kategoriPengeluaran ?? [], true);
                        @endphp

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select id="kategori" name="kategori" class="form-select" required>
                                @foreach ($kategoriPengeluaran ?? [] as $kp)
                                    <option value="{{ $kp }}" {{ ($kategoriSaatIni === $kp || (!$kategoriSaatIni && $transaksi->barangs->first() && $transaksi->barangs->first()->kategori_barang === $kp)) ? 'selected' : '' }}>
                                        {{ ucfirst($kp) }}
                                    </option>
                                @endforeach
                                <option value="Lainnya" {{ $isKategoriLainnya ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3" id="wrap-kategori-lainnya"
                            style="{{ $isKategoriLainnya ? '' : 'display:none;' }}">
                            <label for="kategori_lainnya" class="form-label">Kategori (Lainnya)</label>
                            <input type="text" id="kategori_lainnya" name="kategori_lainnya" class="form-control"
                                value="{{ $isKategoriLainnya ? $kategoriSaatIni : '' }}"
                                placeholder="Isi kategori pengeluaran">
                        </div>
                    @endif

                    <input type="hidden" name="jenis" value="{{ $transaksi->jenis }}">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Toggle input "Kategori (Lainnya)"
            document.addEventListener('DOMContentLoaded', () => {
                const selectKategori = document.getElementById('kategori');
                const wrapLainnya = document.getElementById('wrap-kategori-lainnya');
                const inputLainnya = document.getElementById('kategori_lainnya');

                function toggleLainnya() {
                    if (!selectKategori) return;
                    const isLainnya = selectKategori.value === 'Lainnya';
                    wrapLainnya.style.display = isLainnya ? '' : 'none';
                    if (inputLainnya) inputLainnya.required = isLainnya;
                }

                if (selectKategori) {
                    selectKategori.addEventListener('change', toggleLainnya);
                    toggleLainnya();
                }
            });
        </script>
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#3085d6'
                });
            </script>
        @endif
        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#d33'
                });
            </script>
        @endif
    @endpush
@endsection
