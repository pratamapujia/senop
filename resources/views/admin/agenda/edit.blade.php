@extends('admin.layouts.main')

@section('title')
  <title>Form Edit Data</title>
  <link rel="stylesheet" href="{{ asset('assets/admin/extensions/quill/quill.snow.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/extensions/flatpickr/flatpickr.min.css') }}">

  <style>
    /* 1. Kotak Utama Kalender */
    .flatpickr-calendar {
      border-radius: 16px !important;
      border: 1px solid #e2e8f0 !important;
      box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1), 0 8px 10px -6px rgba(15, 23, 42, 0.05) !important;
      font-family: inherit !important;
      padding: 4px;
    }

    /* 2. Header Bulan & Tahun */
    .flatpickr-months {
      align-items: center !important;
      padding: 4px 4px 10px 4px !important;
    }

    .flatpickr-current-month {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      padding-top: 0 !important;
      height: auto !important;
    }

    /* 1. Dropdown Select Bulan */
    .flatpickr-current-month .flatpickr-monthDropdown-months {
      appearance: none !important;
      -webkit-appearance: none !important;
      background-color: #f8fafc !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      color: #1e293b !important;
      font-weight: 700 !important;
      font-size: 14px !important;
      padding: 5px 26px 5px 12px !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      /* Ikon panah dropdown custom berwarna biru/abu modern */
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
      background-repeat: no-repeat !important;
      background-position: right 8px center !important;
    }

    .flatpickr-current-month .flatpickr-monthDropdown-months:hover,
    .flatpickr-current-month .flatpickr-monthDropdown-months:focus {
      background-color: #f2f2f2 !important;
      border-color: #3950a2 !important;
      color: #3950a2 !important;
      outline: none !important;
    }

    /* Opsi di dalam Dropdown Bulan */
    .flatpickr-current-month .flatpickr-monthDropdown-months .flatpickr-monthDropdown-month {
      background-color: #ffffff !important;
      color: #1e293b !important;
      font-weight: 600 !important;
    }

    /* 2. Input Tahun (Sejajar dengan Select Bulan) */
    .flatpickr-current-month .numInputWrapper {
      width: 72px !important;
      background-color: #f8fafc !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      padding: 3px 6px !important;
      transition: all 0.2s ease !important;
    }

    .flatpickr-current-month .numInputWrapper:hover {
      background-color: #f2f2f2 !important;
      border-color: #3950a2 !important;
    }

    .flatpickr-current-month input.cur-year {
      font-weight: 700 !important;
      font-size: 14px !important;
      color: #1e293b !important;
      padding: 0 2px !important;
    }

    /* Panah Naik/Turun pada Tahun */
    .flatpickr-current-month .numInputWrapper span.arrowUp:after {
      border-bottom-color: #3950a2 !important;
    }

    .flatpickr-current-month .numInputWrapper span.arrowDown:after {
      border-top-color: #3950a2 !important;
    }

    /* 3. Tombol Panah Kiri & Kanan (Prev / Next Month) */
    .flatpickr-months .flatpickr-prev-month,
    .flatpickr-months .flatpickr-next-month {
      position: static !important;
      width: 32px !important;
      height: 32px !important;
      padding: 0 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      border-radius: 10px !important;
      background-color: #f8fafc !important;
      border: 1px solid #e2e8f0 !important;
      color: #475569 !important;
      transition: all 0.2s ease !important;
    }

    .flatpickr-months .flatpickr-prev-month svg,
    .flatpickr-months .flatpickr-next-month svg {
      width: 12px !important;
      height: 12px !important;
      fill: currentColor !important;
    }

    .flatpickr-months .flatpickr-prev-month:hover,
    .flatpickr-months .flatpickr-next-month:hover {
      background-color: #3950a2 !important;
      border-color: #3950a2 !important;
      color: #ffffff !important;
    }

    /* Sembunyikan panah prev jika disabled (karena minDate: "today") */
    .flatpickr-months .flatpickr-prev-month.flatpickr-disabled {
      opacity: 0.35 !important;
      pointer-events: none !important;
    }

    /* 3. Nama Hari (Sen, Sel, Rab...) */
    span.flatpickr-weekday {
      color: #64748b !important;
      font-weight: 700 !important;
      font-size: 12px !important;
    }

    /* 4. Tanggal Awal & Tanggal Akhir Rentang */
    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange,
    .flatpickr-day.selected:hover,
    .flatpickr-day.startRange:hover,
    .flatpickr-day.endRange:hover {
      background: #3950a2 !important;
      border-color: #3950a2 !important;
      color: #ffffff !important;
      font-weight: 700;
    }

    /* 5. Area Tanggal di Tengah Rentang (inRange) */
    .flatpickr-day.inRange {
      background: #f2f2f2 !important;
      /* Biru sangat muda */
      border-color: #f2f2f2 !important;
      color: #3950a2 !important;
      box-shadow: -5px 0 0 #f2f2f2, 5px 0 0 #f2f2f2 !important;
    }

    /* 6. Penanda Hari Ini (Today) */
    .flatpickr-day.today {
      border-color: #3950a2 !important;
      color: #3950a2;
      font-weight: 700;
    }

    .flatpickr-day.today:hover {
      background: #dbeafe !important;
      color: #1e40af !important;
    }

    /* 7. Hover pada Tanggal Biasa */
    .flatpickr-day:hover {
      background: #f1f5f9 !important;
      border-color: #f1f5f9 !important;
    }

    /* 8. Tanggal yang Dinonaktifkan (Hari yang sudah lewat) */
    .flatpickr-day.flatpickr-disabled,
    .flatpickr-day.flatpickr-disabled:hover {
      color: #cbd5e1 !important;
      background: transparent !important;
      border-color: transparent !important;
    }
  </style>
@endsection

@section('main')
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3>Form Edit Data</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
          <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('dm-agenda.index') }}">Data Agenda</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">
                Form Edit Data
              </li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <div class="page-content">
    <div class="flash-data" data-error="{{ Session::get('error') }}"></div>
    <div class="card">
      <div class="card-header">
        <div class="media d-flex align-items-center">
          <div class="me-3">
            <h5>Data Guru dan Staff</h5>
          </div>
          <div class="ms-auto">
            <a href="{{ route('dm-agenda.index') }}" class="btn icon icon-left btn-primary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="{{ route('dm-agenda.update', $agenda->id) }}" class="form" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group">
                <label class="form-label" for="judul">Judul</label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" placeholder="Masukkan Judul" value="{{ old('judul', $agenda->judul) }}">
                @error('judul')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
              </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group">
                <label class="form-label" for="tempat">Tempat</label>
                <input type="text" class="form-control @error('tempat') is-invalid @enderror" name="tempat" placeholder="Masukkan Tempat" value="{{ old('tempat', $agenda->tempat) }}">
                @error('tempat')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
              </div>
            </div>
            @php
              // Susun format default untuk Flatpickr ("YYYY-MM-DD" atau "YYYY-MM-DD to YYYY-MM-DD")
              $defaultTanggal = $agenda->tanggal_mulai;
              if ($agenda->tanggal_selesai && $agenda->tanggal_selesai !== $agenda->tanggal_mulai) {
                  $defaultTanggal .= ' to ' . $agenda->tanggal_selesai;
              }

              // Batas minimal tanggal: gunakan tanggal mulai lama jika sudah lewat, atau hari ini jika belum lewat
              $minDate = \Carbon\Carbon::parse($agenda->tanggal_mulai)->isPast() ? $agenda->tanggal_mulai : now()->format('Y-m-d');
            @endphp

            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group">
                <label class="form-label" for="tanggal">Tanggal Kegiatan</label>
                <input type="text" id="tanggal" class="form-control bg-white @error('tanggal') is-invalid @enderror" name="tanggal" value="{{ old('tanggal', $defaultTanggal) }}" readonly required>
                <small class="text-muted">Klik 1 tanggal untuk agenda sehari, atau klik tanggal awal & akhir untuk rentang hari.</small>
                @error('tanggal')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
              </div>
            </div>
            <div class="col-12 col-md-6 col-lg-12">
              <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi</label>

                <!-- Input hidden ini yang akan dikirim ke Controller -->
                <input type="hidden" name="deskripsi" id="input_deskripsi" value="{{ old('deskripsi', $agenda->deskripsi ?? '') }}">

                <!-- Wadah editor Quill -->
                <!-- Kita cetak value-nya di sini agar saat edit/error, teksnya kembali muncul -->
                <div id="full" class="@error('deskripsi') is-invalid @enderror">{!! old('deskripsi', $agenda->deskripsi ?? '') !!}</div>

                @error('deskripsi')
                  <div class="invalid-feedback d-block">
                    {{ $message }}
                  </div>
                @enderror
              </div>
            </div>
            <div class="col-6 mt-2">
              <button class="btn btn-primary icon icon-left btn-block">
                <i class="fas fa-paper-plane"></i> Simpan
              </button>
            </div>
            <div class="col-6 mt-2">
              <button type="reset" class="btn btn-secondary icon icon-left btn-block">
                <i class="fas fa-sync"></i> Reset
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('js')
  <script src="{{ asset('assets/admin/extensions/quill/quill.min.js') }}"></script>
  <script src="{{ asset('assets/admin/extensions/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/admin/extensions/flatpickr/l10n/id.js') }}"></script>
  <script>
    var quill = new Quill("#full", {
      bounds: "#full-container .editor",
      modules: {
        toolbar: [
          [{
            font: []
          }, {
            size: []
          }],
          ["bold", "italic", "underline", "strike"],
          [{
            color: []
          }, {
            background: []
          }],
          [{
            script: "super"
          }, {
            script: "sub"
          }],
          [{
              list: "ordered"
            },
            {
              list: "bullet"
            },
            {
              indent: "-1"
            },
            {
              indent: "+1"
            },
          ],
          ["direction", {
            align: []
          }],
          ["link", "image", "video"],
          ["clean"],
        ],
      },
      theme: "snow",
    });

    // Sinkronisasi isi Quill ke input tersembunyi setiap kali ada perubahan teks
    quill.on('text-change', function(delta, oldDelta, source) {
      // Mengambil isi HTML dari editor
      let html = quill.root.innerHTML;

      // Quill secara default menaruh <p><br></p> jika editor kosong.
      // Kita kosongkan saja agar validasi 'required' di Laravel bisa berfungsi dengan akurat.
      if (html === '<p><br></p>') {
        html = '';
      }

      // Masukkan ke input tersembunyi
      document.getElementById('input_deskripsi').value = html;
    });

    // Inisialisasi Flatpickr untuk input tanggal
    document.addEventListener('DOMContentLoaded', function() {
      flatpickr("#tanggal", {
        mode: "range",
        minDate: "{{ $minDate }}",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d-m-Y",
        allowInput: false
      });
    });
  </script>
@endsection
