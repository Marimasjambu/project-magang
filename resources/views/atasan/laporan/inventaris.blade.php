<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\laporan\inventaris.blade.php -->
<div class="tab-pane fade show active" id="inventaris-content" role="tabpanel" aria-labelledby="inventaris-tab">
    <!-- Header dengan Total Badge -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Data Inventaris</h5>
        <div class="badge bg-primary shadow-sm" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $inventaris->total() }} Barang
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0" id="inventaris-table"
                style="white-space: normal; word-wrap: break-word;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 15%; min-width: 120px;">Nama Barang</th>
                        <th class="text-center" style="width: 5%;">Jumlah</th>
                        <th style="width: 10%;">Kategori</th>
                        <th style="width: 10%;">Kepemilikan</th>
                        <th class="text-center" style="width: 8%;">Kondisi</th>
                        <th style="width: 10%;">Tanggal Beli</th>
                        <th style="width: 15%; min-width: 150px;">Spesifikasi</th>
                        <th class="text-center" style="width: 8%;">Foto</th>
                        <th style="width: 16%; min-width: 150px;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="inventaris-tbody">
                    @forelse ($inventaris as $index => $barang)
                        <tr>
                            <td class="text-center">{{ $inventaris->firstItem() + $index }}</td>
                            <td><strong>{{ $barang->nama_barang ?? '-' }}</strong></td>
                            <td class="text-center">{{ $barang->jumlah ?? '-' }}</td>
                            <td>
                                @php
                                    $badgeKategori = match ($barang->kategori_barang) {
                                        'ATK' => 'bg-info',
                                        'elektronik' => 'bg-primary',
                                        'konsumsi' => 'bg-success',
                                        'kebersihan' => 'bg-warning text-dark',
                                        'lainnya' => 'bg-secondary',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeKategori }}">{{ $barang->kategori_barang }}</span>
                            </td>
                            <td>
                                @php
                                    $badgeKepemilikan = match ($barang->status_kepemilikan) {
                                        'pribadi' => 'bg-success',
                                        'pinjam' => 'bg-warning text-dark',
                                        'sewa' => 'bg-info',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span
                                    class="badge {{ $badgeKepemilikan }}">{{ ucfirst($barang->status_kepemilikan) }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $barang->kondisi == 'layak' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($barang->kondisi) }}
                                </span>
                            </td>
                            <td>{{ $barang->tanggal_beli ? \Carbon\Carbon::parse($barang->tanggal_beli)->format('d M Y') : '-' }}
                            </td>
                            <td style="max-width: 150px; word-break: break-word;">{{ $barang->spesifikasi ?? '-' }}
                            </td>
                            <td class="text-center">
                                @if (!empty($barang->foto))
                                    <button type="button" class="btn btn-sm btn-primary view-photo-btn"
                                        data-photo="{{ asset('uploads/inventaris/' . $barang->foto) }}"
                                        data-bs-toggle="modal" data-bs-target="#photoModal">
                                        <i class="fas fa-image"></i> Lihat
                                    </button>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="max-width: 150px; word-break: break-word;">{{ $barang->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-3">
                                <em>Tidak ada data inventaris untuk periode ini.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Photo View -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Foto Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-2">
                    <div id="photoContent"></div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @if ($inventaris->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $inventaris->firstItem() ?? 0 }} - {{ $inventaris->lastItem() ?? 0 }} dari
                {{ $inventaris->total() }} data
            </div>
            <div>
                {{ $inventaris->fragment('inventaris-content')->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.view-photo-btn');
        const photoContent = document.getElementById('photoContent');

        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const photoUrl = this.dataset.photo || '';
                if (photoUrl.trim() !== '') {
                    photoContent.innerHTML = '<img src="' + photoUrl +
                        '" alt="Foto Barang" class="img-fluid" style="max-width:100%; height:auto;">';
                } else {
                    photoContent.innerHTML = '<p>Tidak ada foto tersedia.</p>';
                }
            });
        });

        const modalEl = document.getElementById('photoModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function() {
                if (photoContent) photoContent.innerHTML = '';
            });
        }
    });
</script>
