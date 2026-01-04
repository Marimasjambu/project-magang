@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-gradient-primary text-white py-4">
                        <h3 class="mb-0 text-center">
                            <i class="fas fa-edit me-2"></i>
                            Formulir Pendaftaran – {{ $kursus->nama_kursus ?? $kursus->nama }}
                        </h3>
                    </div>

                    <div class="card-body p-4">
                        {{-- Step Indicator --}}
                        <div class="steps-container mb-4">
                            <div class="step-wrapper">
                                <div class="step-item active" data-step="1">
                                    <div class="step-number">1</div>
                                    <div class="step-label">Data Diri</div>
                                </div>
                                <div class="step-line"></div>
                                <div class="step-item" data-step="2">
                                    <div class="step-number">2</div>
                                    <div class="step-label">Jadwal</div>
                                </div>
                                <div class="step-line"></div>
                                <div class="step-item" data-step="3">
                                    <div class="step-number">3</div>
                                    <div class="step-label">Fasilitas</div>
                                </div>
                                <div class="step-line"></div>
                                <div class="step-item" data-step="4">
                                    <div class="step-number">4</div>
                                    <div class="step-label">Pembayaran</div>
                                </div>
                            </div>
                        </div>

                        <div id="globalAlert" class="alert d-none"></div>

                        {{-- STEP 1: DATA DIRI --}}
                        <form id="form-step-1" class="wizard-step"
                            data-action="{{ route('admin.pendaftaran.storeDataDiri', $kursus->id_kursus ?? $kursus->id) }}">
                            @csrf
                            <input type="hidden" name="paket_kursus_id" value="{{ request()->get('paket_kursus_id') }}">
                            <div id="errors-1" class="alert alert-danger d-none"></div>

                            <div class="form-section-title">
                                <i class="fas fa-user-circle me-2"></i>Informasi Pribadi
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="nama"
                                            placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No HP <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="no_hp"
                                            placeholder="08xxxxxxxxxx" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" name="email"
                                            placeholder="email@example.com" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        <input type="date" class="form-control" name="tanggal_lahir" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.pendaftaran') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Lanjut: Jadwal <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>

                        {{-- STEP 2: JADWAL --}}
                        <form id="form-step-2" class="wizard-step d-none"
                            data-action="{{ route('admin.pendaftaran.storeJadwal', $kursus->id_kursus ?? $kursus->id) }}">
                            @csrf
                            <div id="errors-2" class="alert alert-danger d-none"></div>

                            <div class="form-section-title">
                                <i class="fas fa-calendar-alt me-2"></i>Pengaturan Jadwal
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah Pertemuan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                        <input type="number" class="form-control" name="jumlah_pertemuan"
                                            value="{{ $paket->jml_pertemuan ?? '' }}" readonly
                                            style="background-color: #e9ecef;">
                                        <span class="input-group-text">Pertemuan</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                        <input type="date" class="form-control" name="tanggal_mulai" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Hari Pertemuan <span class="text-danger">*</span></label>
                                <div class="days-container">
                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                        <div class="day-checkbox">
                                            <input class="form-check-input" type="checkbox" name="hari[]"
                                                value="{{ $hari }}" id="hari_{{ $hari }}">
                                            <label class="form-check-label" for="hari_{{ $hari }}">
                                                {{ $hari }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jam Pertemuan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    <input type="time" class="form-control" name="jam" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-step">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Lanjut: Fasilitas <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>

                        {{-- STEP 3: FASILITAS --}}
                        <form id="form-step-3" class="wizard-step d-none"
                            data-action="{{ route('admin.pendaftaran.storeFasilitas', $kursus->id_kursus ?? $kursus->id) }}">
                            @csrf
                            <div id="errors-3" class="alert alert-danger d-none"></div>

                            <div class="form-section-title">
                                <i class="fas fa-laptop me-2"></i>Pilih Fasilitas Pembelajaran
                            </div>

                            <div class="facilities-container mb-3">
                                @foreach (['Laptop Kursus', 'PC Kursus', 'Laptop Pribadi'] as $index => $f)
                                    <div class="facility-card">
                                        <input class="form-check-input" type="radio" name="fasilitas"
                                            value="{{ $f }}" id="fasilitas_{{ $index }}" required>
                                        <label class="facility-label" for="fasilitas_{{ $index }}">
                                            <i
                                                class="fas {{ $f == 'Laptop Kursus' || $f == 'Laptop Pribadi' ? 'fa-laptop' : 'fa-desktop' }} fa-2x mb-2"></i>
                                            <span class="d-block">{{ $f }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-step">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Lanjut: Pembayaran <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>

                        {{-- STEP 4: PEMBAYARAN --}}
                        <form id="form-step-4" class="wizard-step d-none"
                            data-action="{{ route('admin.pendaftaran.storePembayaran', $kursus->id_kursus ?? $kursus->id) }}">
                            @csrf
                            <div id="errors-4" class="alert alert-danger d-none"></div>

                            <div class="form-section-title">
                                <i class="fas fa-credit-card me-2"></i>Informasi Pembayaran
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                        <select class="form-select" name="metode_pembayaran" required>
                                            <option value="">-- Pilih Metode --</option>
                                            <option value="cash">Cash</option>
                                            <option value="transfer">Transfer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Pembayaran <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-wallet"></i></span>
                                        <select class="form-select" name="jenis_pembayaran" id="jenis_pembayaran"
                                            required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="lunas">Lunas</option>
                                            <option value="cicil">Cicil</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 d-none" id="jumlah_cicilan_container">
                                <label class="form-label">Jumlah Cicilan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                                    <input type="number" class="form-control" name="jumlah_cicilan"
                                        placeholder="Contoh: 3" min="2" max="12">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-step">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save me-2"></i>Simpan Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Success --}}
    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-body text-center p-5">
                    <div class="success-icon mb-4">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-success fw-bold mb-3">Pendaftaran Berhasil!</h3>
                    <p class="text-muted mb-4">
                        Data pendaftaran peserta telah berhasil disimpan ke dalam sistem.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.pendaftaran') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Tambah Pendaftaran Baru
                        </a>
                        <a href="{{ route('admin.pendaftaran.pendaftarIndex') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>Lihat Data Pendaftar
                        </a>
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

        /* Step Indicator */
        .steps-container {
            padding: 1rem 0;
        }

        .step-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 600px;
            margin: 0 auto;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
        }

        .step-item.active .step-number {
            background: #4e73df;
            color: white;
            border-color: #4e73df;
            box-shadow: 0 0 12px rgba(78, 115, 223, 0.5);
            transform: scale(1.05);
        }

        .step-item.completed .step-number {
            background: #1cc88a;
            color: white;
            border-color: #1cc88a;
        }

        .step-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6c757d;
            text-align: center;
        }

        .step-item.active .step-label {
            color: #4e73df;
            font-weight: 700;
        }

        .step-line {
            width: 80px;
            height: 2px;
            background: #e9ecef;
            margin: 0 0.5rem;
            margin-bottom: 2.5rem;
        }

        .step-item.completed~.step-line {
            background: #1cc88a;
        }

        /* Form Styling */
        .form-section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #5a5c69;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e3e6f0;
        }

        .input-group-text {
            background: #f8f9fc;
            border-right: none;
        }

        .form-control,
        .form-select {
            border-left: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        /* Days Container */
        .days-container {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .day-checkbox {
            flex: 1;
            min-width: 120px;
        }

        .day-checkbox input[type="checkbox"] {
            display: none;
        }

        .day-checkbox label {
            display: block;
            padding: 0.75rem;
            text-align: center;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .day-checkbox input:checked+label {
            background: #4e73df;
            color: white;
            border-color: #4e73df;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
        }

        .day-checkbox label:hover {
            border-color: #4e73df;
        }

        /* Facilities Container */
        .facilities-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .facility-card {
            position: relative;
        }

        .facility-card input[type="radio"] {
            display: none;
        }

        .facility-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            border: 3px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fc;
            height: 100%;
        }

        .facility-card input:checked+.facility-label {
            border-color: #4e73df;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(78, 115, 223, 0.4);
        }

        .facility-label:hover {
            border-color: #4e73df;
            transform: translateY(-2px);
        }

        .facility-label i {
            color: #4e73df;
        }

        .facility-card input:checked+.facility-label i {
            color: white;
        }

        /* Modal Success */
        .modal-content {
            border-radius: 20px;
        }

        .success-icon {
            font-size: 80px;
            color: #1cc88a;
            animation: scaleIn 0.5s ease;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Buttons */
        .btn {
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 768px) {
            .step-wrapper {
                flex-direction: column;
            }

            .step-line {
                width: 3px;
                height: 50px;
                margin: 0.5rem 0;
            }

            .facilities-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function() {
            const steps = [1, 2, 3, 4];
            let current = 1;

            const forms = {
                1: document.getElementById('form-step-1'),
                2: document.getElementById('form-step-2'),
                3: document.getElementById('form-step-3'),
                4: document.getElementById('form-step-4')
            };
            const errorsBox = {
                1: document.getElementById('errors-1'),
                2: document.getElementById('errors-2'),
                3: document.getElementById('errors-3'),
                4: document.getElementById('errors-4')
            };
            const stepItems = document.querySelectorAll('.step-item');
            const globalAlert = document.getElementById('globalAlert');
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));

            function setStep(step) {
                current = step;
                steps.forEach(s => {
                    forms[s].classList.toggle('d-none', s !== step);
                    errorsBox[s].classList.add('d-none');
                    errorsBox[s].innerHTML = '';

                    stepItems[s - 1].classList.remove('active', 'completed');
                    if (s === step) {
                        stepItems[s - 1].classList.add('active');
                    } else if (s < step) {
                        stepItems[s - 1].classList.add('completed');
                    }
                });
                globalAlert.classList.add('d-none');
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            document.querySelectorAll('.prev-step').forEach(btn => {
                btn.addEventListener('click', () => setStep(Math.max(1, current - 1)));
            });

            // Tampilkan field cicilan
            const jenis = document.getElementById('jenis_pembayaran');
            const cicilanWrap = document.getElementById('jumlah_cicilan_container');
            if (jenis) {
                jenis.addEventListener('change', () => {
                    cicilanWrap.classList.toggle('d-none', jenis.value !== 'cicil');
                    if (jenis.value === 'cicil') {
                        cicilanWrap.querySelector('input').setAttribute('required', 'required');
                    } else {
                        cicilanWrap.querySelector('input').removeAttribute('required');
                    }
                });
            }

            async function submitStep(step) {
                const form = forms[step];
                const action = form.getAttribute('data-action');
                const formData = new FormData(form);

                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';

                try {
                    const res = await fetch(action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value
                        },
                        body: formData
                    });

                    if (res.status === 422) {
                        const data = await res.json();
                        const errs = data.errors || {};
                        const list = Object.values(errs).flat().map(e => `<li>${e}</li>`).join('');
                        errorsBox[step].innerHTML = `<ul class="mb-0">${list}</ul>`;
                        errorsBox[step].classList.remove('d-none');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        return;
                    }

                    if (!res.ok) throw new Error('Gagal menyimpan (status ' + res.status + ')');

                    const data = await res.json();

                    // Jika step terakhir, tampilkan modal
                    if (step === 4) {
                        successModal.show();
                        return;
                    }

                    // Next step
                    if (step < steps.length) {
                        setStep(step + 1);
                    }

                } catch (e) {
                    globalAlert.className = 'alert alert-danger';
                    globalAlert.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>' + (e.message ||
                        'Terjadi kesalahan.');
                    globalAlert.classList.remove('d-none');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            }

            steps.forEach(step => {
                forms[step].addEventListener('submit', (ev) => {
                    ev.preventDefault();
                    submitStep(step);
                });
            });

            setStep(1);
        })();
    </script>
@endpush