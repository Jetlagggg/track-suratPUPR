<x-app-layout>
    <x-slot name="header"></x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="bg-primary text-white rounded-4 p-4 mb-4 shadow-sm position-relative overflow-hidden" style="background: linear-gradient(45deg, #0d6efd, #0a58ca);">
                <div class="position-relative z-10">
                    <h2 class="fw-bold fs-3">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                    <p class="mb-0 opacity-75">Sistem Informasi Arsip Surat - Dinas Pekerjaan Umum & Penataan Ruang</p>
                </div>
                <i class="bi bi-folder2-open position-absolute top-50 end-0 translate-middle-y me-4 text-white opacity-25" style="font-size: 6rem;"></i>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary rounded-3">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 small">Total Arsip</h6>
                                <h2 class="mb-0 fw-bold text-dark">{{ $totalSurat }}</h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                                <i class="bi bi-envelope-paper-fill fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-success rounded-3">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 small">Masuk Hari Ini</h6>
                                <h2 class="mb-0 fw-bold text-dark">{{ $suratHariIni }}</h2>
                            </div>
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                                <i class="bi bi-calendar-check-fill fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning rounded-3">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 small">Status 'Masuk'</h6>
                                <h2 class="mb-0 fw-bold text-dark">{{ $statusMasuk }}</h2>
                            </div>
                            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                                <i class="bi bi-hourglass-split fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg rounded-4">
                <div class="p-4 bg-white border-bottom border-gray-200">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <h4 class="fw-bold text-dark mb-0"><i class="bi bi-table me-2 text-secondary"></i>Daftar Surat Masuk</h4>
                        
                        <div>
                            <a href="{{ route('surat.cetak') }}" target="_blank" class="btn btn-danger fw-bold shadow-sm rounded-pill px-4 me-2">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Laporan
                            </a>

                            <a href="{{ route('surat.create') }}" class="btn btn-primary fw-bold shadow-sm rounded-pill px-4">
                                <i class="bi bi-plus-lg me-1"></i> Input Surat Baru
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelSurat" class="table table-hover align-middle" style="width:100%">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="py-3 ps-3 rounded-start">No</th>
                                    <th class="py-3">No. Surat</th>
                                    <th class="py-3">Pengirim</th>
                                    <th class="py-3">Perihal</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3 pe-3 rounded-end text-center" style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($surat as $key => $s)
                                <tr>
                                    <td class="ps-3 fw-bold text-muted">{{ $key + 1 }}</td>
                                    <td class="fw-semibold text-primary">{{ $s->no_surat }}</td>
                                    <td>{{ $s->pengirim }}</td>
                                    <td>{{ Str::limit($s->perihal, 30) }}</td>
                                    <td>
                                        <span class="d-block fw-bold text-dark">{{ date('d M Y', strtotime($s->tgl_surat)) }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($s->tgl_surat)->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-2 rounded-pill">
                                            {{ $s->status }}
                                        </span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            
                                            <a href="{{ route('surat.show', $s->id) }}" class="btn btn-sm btn-light border text-primary" title="Lihat Detail & Tracking" data-bs-toggle="tooltip">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>

                                            <a href="{{ route('surat.edit', $s->id) }}" class="btn btn-sm btn-light border text-warning" title="Edit Data" data-bs-toggle="tooltip">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('surat.destroy', $s->id) }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN? \nData surat {{ $s->no_surat }} akan dihapus permanen!');" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Permanen" data-bs-toggle="tooltip">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Inisialisasi DataTables
            $('#tabelSurat').DataTable({
                "language": {
                    "search": "Cari Surat:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ surat",
                    "paginate": { "next": "Lanjut", "previous": "Mundur" },
                    "zeroRecords": "Tidak ada data surat yang ditemukan"
                },
                "dom": '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>'
            });

            // 2. Inisialisasi Tooltip Bootstrap (Biar muncul tulisan pas hover tombol)
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
</x-app-layout>