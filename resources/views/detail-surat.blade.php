<x-app-layout>
    <x-slot name="header"></x-slot>

    <style>
        /* Desain Garis Vertikal */
        .timeline-vertical {
            list-style: none;
            padding: 20px 0;
            position: relative;
        }
        .timeline-vertical:before {
            top: 0;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 3px;
            background-color: #e9ecef; /* Warna Garis Abu */
            left: 20px;
            margin-left: -1.5px;
        }
        
        /* Item Timeline */
        .timeline-vertical > li {
            margin-bottom: 20px;
            position: relative;
        }
        
        /* Kotak Putih (Panel) */
        .timeline-vertical > li > .timeline-panel {
            width: calc(100% - 60px); /* Lebar kotak konten */
            float: right;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            position: relative;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); /* Bayangan halus */
        }
        
        /* Bulatan Ikon (Badge) */
        .timeline-vertical > li > .timeline-badge {
            color: #fff;
            width: 40px;
            height: 40px;
            line-height: 40px;
            font-size: 1.2rem;
            text-align: center;
            position: absolute;
            top: 0;
            left: 0;
            background-color: #6c757d;
            z-index: 100;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Warna-warni Badge sesuai status */
        .timeline-badge.success { background-color: #198754 !important; box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.2); }
        .timeline-badge.warning { background-color: #ffc107 !important; color: #000 !important; box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.2); }
        .timeline-badge.info { background-color: #0dcaf0 !important; box-shadow: 0 0 0 4px rgba(13, 202, 240, 0.2); }
    </style>

    <div class="py-5">
        <div class="container">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Detail & Tracking Arsip</h3>
                    <p class="text-muted mb-0"></p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>

            <div class="row">
                
                <div class="col-lg-5 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-primary text-white py-3 px-4">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i> Informasi Surat</h5>
                        </div>
                        
                        <div class="card-body p-4">
                            
                            <div class="mb-4 text-center bg-light p-4 rounded-3 border border-dashed">
                                @if(Str::endsWith($surat->file_path, '.pdf'))
                                    <i class="bi bi-file-pdf text-danger" style="font-size: 5rem;"></i>
                                    <p class="text-muted small mt-2">Format Dokumen: PDF</p>
                                @else
                                    <img src="{{ asset('storage/'.$surat->file_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                                    <p class="text-muted small mt-2">Format Gambar: JPG/PNG</p>
                                @endif
                                
                                <div class="mt-3">
                                    <a href="{{ asset('storage/'.$surat->file_path) }}" target="_blank" class="btn btn-primary w-100 fw-bold rounded-pill">
                                        <i class="bi bi-download me-2"></i> Download / Baca File
                                    </a>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="text-muted small fw-bold text-uppercase">Nomor Surat</label>
                                <p class="fw-bold fs-5 text-dark mb-0">{{ $surat->no_surat }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small fw-bold text-uppercase">Pengirim</label>
                                <p class="fs-6 mb-0">{{ $surat->pengirim }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small fw-bold text-uppercase">Tanggal Surat</label>
                                <p class="fs-6 mb-0"><i class="bi bi-calendar-event me-1 text-primary"></i> {{ date('d F Y', strtotime($surat->tgl_surat)) }}</p>
                            </div>

                            <div class="mb-0">
                                <label class="text-muted small fw-bold text-uppercase">Perihal / Ringkasan</label>
                                <div class="bg-light p-3 rounded border text-secondary" style="font-style: italic;">
                                    "{{ $surat->perihal }}"
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i> Jejak Aktivitas</h5>
                            <span class="badge bg-primary rounded-pill">{{ $surat->riwayats->count() }} Aktivitas</span>
                        </div>
                        
                        <div class="card-body p-4 bg-light">
                            
                            <ul class="timeline-vertical">
                                @foreach($surat->riwayats as $riwayat)
                                <li>
                                    <div class="timeline-badge shadow-sm 
                                        {{ str_contains(strtolower($riwayat->keterangan), 'diinput') ? 'success' : 
                                          (str_contains(strtolower($riwayat->keterangan), 'diperbarui') ? 'warning' : 'info') }}">
                                        
                                        @if(str_contains(strtolower($riwayat->keterangan), 'diinput'))
                                            <i class="bi bi-plus-lg"></i>
                                        @elseif(str_contains(strtolower($riwayat->keterangan), 'diperbarui'))
                                            <i class="bi bi-pencil-fill"></i>
                                        @else
                                            <i class="bi bi-info-lg"></i>
                                        @endif
                                    </div>

                                    <div class="timeline-panel">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <i class="bi bi-person-circle me-1 text-secondary"></i> {{ $riwayat->user_id }}
                                            </h6> 
                                            <small class="text-muted bg-white px-2 py-1 rounded border">
                                                <i class="bi bi-clock me-1"></i> {{ $riwayat->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        
                                        <p class="mb-1 text-secondary">{{ $riwayat->keterangan }}</p>
                                        
                                        <small class="text-muted d-block mt-2 border-top pt-2" style="font-size: 0.7rem;">
                                            <i class="bi bi-calendar3 me-1"></i> {{ $riwayat->created_at->format('d M Y, H:i:s') }} WITA
                                        </small>
                                    </div>
                                </li>
                                @endforeach
                            </ul>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>