<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-5">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
                                    <i class="bi bi-envelope-plus-fill fs-3"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold text-dark mb-0">Registrasi Surat Masuk</h4>
                                    <p class="text-muted small mb-0">Isi formulir di bawah ini dengan data yang valid.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-5 pt-4">
                            
                            @if ($errors->any())
                                <div class="alert alert-danger mb-4 rounded-3 border-0 bg-danger bg-opacity-10 text-danger">
                                    <ul class="mb-0 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Nomor Surat</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-hash"></i></span>
                                        <input type="text" name="no_surat" class="form-control bg-light border-start-0 ps-0" placeholder="Contoh: 001/DINAS-PU/I/2026" required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Pengirim</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                                            <input type="text" name="pengirim" class="form-control bg-light border-start-0 ps-0" placeholder="Nama Instansi / Orang" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Tanggal Surat</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                                            <input type="date" name="tgl_surat" class="form-control bg-light border-start-0 ps-0" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Perihal / Ringkasan</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted align-items-start pt-2"><i class="bi bi-card-text"></i></span>
                                        <textarea name="perihal" class="form-control bg-light border-start-0 ps-0" rows="3" placeholder="Isi ringkasan surat di sini..."></textarea>
                                    </div>
                                </div>

                                <div class="mb-5">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Upload File (Scan/Foto)</label>
                                    <div class="border-2 border-dashed border-secondary border-opacity-25 rounded-3 p-4 text-center hover-bg-light position-relative" style="background-color: #f8f9fa;">
                                        <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2"></i>
                                        <p class="small text-muted mb-1">Klik untuk memilih file surat</p>
                                        <input type="file" name="file_surat" class="form-control position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer" required>
                                        <div class="text-xs text-secondary opacity-50">Format: PDF, JPG, PNG (Max: 5MB)</div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="{{ route('dashboard') }}" class="btn btn-light text-muted fw-bold px-4 py-2 me-md-2 rounded-3">Batal</a>
                                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2 rounded-3 shadow-sm">
                                        <i class="bi bi-save2 me-2"></i> Simpan Data
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Opsional: Biar pas pilih file, nama filenya muncul
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            let fileName = e.target.files[0].name;
            let textElement = e.target.parentElement.querySelector('p');
            textElement.textContent = "Terpilih: " + fileName;
            textElement.classList.add('text-success', 'fw-bold');
        });
    </script>
</x-app-layout>