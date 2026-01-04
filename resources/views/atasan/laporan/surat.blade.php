<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\laporan\surat.blade.php -->
<div class="tab-pane fade" id="surat-content" role="tabpanel" aria-labelledby="surat-tab">
    <!-- Header dengan Total Badge -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Arsip Surat</h5>
        <div class="badge bg-primary shadow-sm" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $surat->total() }} Surat
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0" id="surat-table"
                style="white-space: normal; word-wrap: break-word;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 10%;">No Surat</th>
                        <th class="text-center" style="width: 8%;">Kategori</th>
                        <th style="width: 10%;">Tanggal Surat</th>
                        <th style="width: 12%; min-width: 120px;">Dari/Pengirim</th>
                        <th style="width: 12%; min-width: 120px;">Kepada/Penerima</th>
                        <th style="width: 15%; min-width: 150px;">Perihal</th>
                        <th style="width: 10%;">Tgl Diterima</th>
                        <th style="width: 15%; min-width: 150px;">Deskripsi</th>
                        <th class="text-center" style="width: 5%;">File</th>
                    </tr>
                </thead>
                <tbody id="surat-tbody">
                    @forelse ($surat as $index => $surat_item)
                        <tr>
                            <td class="text-center">{{ $surat->firstItem() + $index }}</td>
                            <td><strong>{{ $surat_item->no_surat ?? '-' }}</strong></td>
                            <td class="text-center">
                                <span
                                    class="badge {{ $surat_item->kategori_surat == 'masuk' ? 'bg-success' : 'bg-primary' }}">
                                    {{ ucfirst($surat_item->kategori_surat) }}
                                </span>
                            </td>
                            <td>{{ $surat_item->tanggal_surat ? \Carbon\Carbon::parse($surat_item->tanggal_surat)->format('d M Y') : '-' }}
                            </td>
                            <td style="max-width: 120px; word-break: break-word;">
                                {{ $surat_item->kategori_surat == 'masuk' ? $surat_item->dari ?? ($surat_item->pengirim ?? '-') : $surat_item->pengirim ?? ($surat_item->dari ?? '-') }}
                            </td>
                            <td style="max-width: 120px; word-break: break-word;">
                                {{ $surat_item->kategori_surat == 'masuk' ? $surat_item->kepada ?? ($surat_item->penerima ?? '-') : $surat_item->penerima ?? ($surat_item->kepada ?? '-') }}
                            </td>
                            <td style="max-width: 150px; word-break: break-word;">
                                <strong>{{ $surat_item->perihal ?? '-' }}</strong></td>
                            <td>{{ $surat_item->tanggal_diterima ? \Carbon\Carbon::parse($surat_item->tanggal_diterima)->format('d M Y') : '-' }}
                            </td>
                            <td style="max-width: 150px; word-break: break-word;">
                                {{ $surat_item->deskripsi_surat ?? '-' }}</td>
                            <td class="text-center">
                                @if ($surat_item->file_surat)
                                    @php
                                        $extension = pathinfo($surat_item->file_surat, PATHINFO_EXTENSION);
                                        $isPDF = strtolower($extension) == 'pdf';
                                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                                    @endphp

                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#fileModal{{ $surat_item->id }}">
                                        <i
                                            class="fas fa-{{ $isPDF ? 'file-pdf' : ($isImage ? 'image' : 'file') }}"></i>
                                        Lihat
                                    </button>

                                    <!-- Modal File -->
                                    <div class="modal fade" id="fileModal{{ $surat_item->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">{{ $surat_item->no_surat }} -
                                                        {{ $surat_item->perihal }}</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if ($isPDF)
                                                        <embed src="{{ asset('storage/' . $surat_item->file_surat) }}"
                                                            type="application/pdf" width="100%" height="600px">
                                                    @elseif($isImage)
                                                        <img src="{{ asset('storage/' . $surat_item->file_surat) }}"
                                                            class="img-fluid" alt="{{ $surat_item->perihal }}">
                                                    @else
                                                        <p class="text-center">File tidak dapat ditampilkan. <a
                                                                href="{{ asset('storage/' . $surat_item->file_surat) }}"
                                                                target="_blank">Download file</a></p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="{{ asset('storage/' . $surat_item->file_surat) }}"
                                                        class="btn btn-success" download>
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-3">
                                <em>Tidak ada data surat untuk periode ini.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($surat->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $surat->firstItem() ?? 0 }} - {{ $surat->lastItem() ?? 0 }} dari {{ $surat->total() }}
                data
            </div>
            <div>
                {{ $surat->fragment('surat-content')->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
