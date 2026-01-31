<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-header bg-warning bg-opacity-10 border-bottom-0 pt-4 pb-0 px-5">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-warning text-dark p-3 rounded-circle me-3">
                                    <i class="bi bi-pencil-square fs-3"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold text-dark mb-0">Edit Surat Masuk</h4>
                                    <p class="text-muted small mb-0">Silakan ubah data yang diperlukan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-5 pt-4">
                            <form action="{{ route('surat.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT') <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary small">Nomor Surat</label>
                                    <input type="text" name="no_surat" class="form-control bg-light" value="{{ old('no_surat', $surat->no_surat) }}" required>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small">Pengirim</label>
                                        <input type="text" name="pengirim" class="form-control bg-light" value="{{ old('pengirim', $surat->pengirim) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small">Tanggal Surat</label>
                                        <input type="date" name="tgl_surat" class="form-control bg-light" value="{{ old('tgl_surat', $surat->tgl_surat) }}" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary small">Perihal</label>
                                    <textarea name="perihal" class="form-control bg-light" rows="3">{{ old('perihal', $surat->perihal) }}</textarea>
                                </div>

                                <div class="mb-5">
                                    <label class="form-label fw-bold text-secondary small">File Surat (Biarkan kosong jika tidak diganti)</label>
                                    <input type="file" name="file_surat" class="form-control">
                                    @if($surat->file_path)
                                        <div class="form-text text-primary">
                                            <i class="bi bi-check-circle-fill"></i> File saat ini: <a href="{{ asset('storage/'.$surat->file_path) }}" target="_blank">Lihat File</a>
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('dashboard') }}" class="btn btn-light text-muted fw-bold">Batal</a>
                                    <button type="submit" class="btn btn-warning fw-bold px-4 shadow-sm">
                                        <i class="bi bi-check-lg me-2"></i> Update Perubahan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
