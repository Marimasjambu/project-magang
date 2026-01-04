<div class="tab-pane fade" id="transaksi-content" role="tabpanel" aria-labelledby="transaksi-tab">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Data Transaksi</h5>
        <div class="badge bg-primary shadow-sm" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Total: {{ $transaksi->total() }} Transaksi
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0" id="transaksi-table"
                style="white-space: normal; word-wrap: break-word;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th style="width: 12%;">Tanggal</th>
                        <th class="text-center" style="width: 12%;">Jenis</th>
                        <th style="width: 15%;">Kategori</th>
                        <th style="width: 36%; min-width: 200px;">Deskripsi</th>
                        <th class="text-end" style="width: 20%;">Nominal</th>
                    </tr>
                </thead>
                <tbody id="transaksi-tbody">
                    @forelse ($transaksi as $index => $transaksi_item)
                        <tr>
                            <td class="text-center">{{ $transaksi->firstItem() + $index }}</td>
                            <td>{{ $transaksi_item->tanggal ? \Carbon\Carbon::parse($transaksi_item->tanggal)->format('d M Y') : '-' }}
                            </td>
                            <td class="text-center">
                                <span
                                    class="badge {{ $transaksi_item->jenis == 'pemasukan' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($transaksi_item->jenis) }}
                                </span>
                            </td>
                            <td>
                                @if ($transaksi_item->kategori)
                                    <span class="badge bg-info">{{ $transaksi_item->kategori }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="max-width: 200px; word-break: break-word;">
                                {{ $transaksi_item->deskripsi ?? '-' }}</td>
                            <td class="text-end">
                                <strong
                                    class="{{ $transaksi_item->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaksi_item->jenis == 'pemasukan' ? '+' : '-' }} Rp
                                    {{ number_format($transaksi_item->nominal ?? 0, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">
                                <em>Tidak ada data transaksi untuk periode ini.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm mt-3" style="border-radius: 10px;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-end fw-bold">Total Pemasukan:</td>
                            <td class="text-end text-success fw-bold">
                                Rp
                                {{ number_format($transaksi->where('jenis', 'pemasukan')->sum('nominal'), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end fw-bold">Total Pengeluaran:</td>
                            <td class="text-end text-danger fw-bold">
                                Rp
                                {{ number_format($transaksi->where('jenis', 'pengeluaran')->sum('nominal'), 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if ($transaksi->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $transaksi->firstItem() ?? 0 }} - {{ $transaksi->lastItem() ?? 0 }} dari
                {{ $transaksi->total() }} data
            </div>
            <div>
                {{ $transaksi->fragment('transaksi-content')->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
