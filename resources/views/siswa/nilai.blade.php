@extends('layouts.appsiswa') <!-- Menggunakan layout siswa yang sudah terpisah -->

@section('content')
    <div class="container">
        <div class="d-flex justify-content-end">
            <a href="{{ route('siswa') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left fa-sm fa-fw mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
        @if ($detailSiswa->nilai_sikap || $detailSiswa->nilai_tugas || $detailSiswa->nilai_teori || $detailSiswa->nilai_praktik)
            <!-- Card untuk menampilkan nilai -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Nilai</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>NIS:</strong></td>
                                    <td>{{ $detailSiswa->nis ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama:</strong></td>
                                    <td>{{ $detailSiswa->user->name ?? 'Nama tidak tersedia' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kursus:</strong></td>
                                    <td>{{ $detailSiswa->pendaftaran->paket->jenis_paket ?? 'Kursus tidak tersedia' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Instruktur:</strong></td>
                                    <td>{{ $detailSiswa->instruktur->user->name ?? 'Belum ditentukan' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if ($detailSiswa->status == 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($detailSiswa->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card untuk nilai detail -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Komponen Nilai</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Komponen</th>
                                    <th>Nilai</th>
                                    <th>Bobot</th>
                                    <th>Kontribusi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nilai Sikap dan Kedisiplinan</td>
                                    <td>{{ $detailSiswa->nilai_sikap ?? '-' }}</td>
                                    <td>10%</td>
                                    <td>{{ $detailSiswa->nilai_sikap ? number_format($detailSiswa->nilai_sikap * 0.1, 2) : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nilai Tugas</td>
                                    <td>{{ $detailSiswa->nilai_tugas ?? '-' }}</td>
                                    <td>20%</td>
                                    <td>{{ $detailSiswa->nilai_tugas ? number_format($detailSiswa->nilai_tugas * 0.2, 2) : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nilai Teori</td>
                                    <td>{{ $detailSiswa->nilai_teori ?? '-' }}</td>
                                    <td>20%</td>
                                    <td>{{ $detailSiswa->nilai_teori ? number_format($detailSiswa->nilai_teori * 0.2, 2) : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nilai Ujian Praktek</td>
                                    <td>{{ $detailSiswa->nilai_praktik ?? '-' }}</td>
                                    <td>50%</td>
                                    <td>{{ $detailSiswa->nilai_praktik ? number_format($detailSiswa->nilai_praktik * 0.5, 2) : '-' }}
                                    </td>
                                </tr>
                                <tr class="table-primary">
                                    <td><strong>Total Nilai Akhir</strong></td>
                                    <td colspan="2">
                                        <strong>{{ $nilai_akhir ? number_format($nilai_akhir, 2) : '-' }}</strong>
                                    </td>
                                    <td><strong>{{ $nilai_akhir ? '100%' : '-' }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card untuk keterangan nilai -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Keterangan</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Catatan:</strong> Nilai akan muncul setelah instruktur memasukkan nilai untuk Anda.
                        Jika ada nilai yang kosong, silakan hubungi instruktur Anda.
                    </div>
                </div>
            </div>
        @else
            <!-- Pesan jika belum ada nilai -->
            <div class="card shadow mb-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-graduation-cap fa-4x text-gray-300 mb-3"></i>
                    <h4 class="text-gray-600 mb-3">Belum Ada Nilai</h4>
                    <p class="text-gray-500 mb-4">Instruktur belum memasukkan nilai untuk Anda. Nilai akan muncul di sini
                        setelah instruktur menginputkannya.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
