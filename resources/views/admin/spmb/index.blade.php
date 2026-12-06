@extends('admin.layouts.main')

@section('title')
  <title>Data SPMB</title>
  <link rel="stylesheet" href="{{ asset('assets/admin/extensions/flatpickr/flatpickr.min.css') }}">
@endsection

@section('main')
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3>Data SPMB</h3>
          <p class="text-subtitle text-muted">Pengaturan Informasi, Poster & Jadwal Pendaftaran SPMB</p>
        </div>
      </div>
    </div>

    <section class="section">
      {{-- Sweetalert --}}
      <div class="flash-data" data-success="{{ Session::get('success') }}" data-error="{{ Session::get('error') }}"></div>

      <div class="row">
        <div class="col-12 col-lg-7">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">
                {{ $spmb ? 'Edit Data & Jadwal SPMB' : 'Tambah Data & Jadwal SPMB' }}
              </h5>
            </div>
            <div class="card-body">
              <form action="{{ route('spmb.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Saklar Aktif / Nonaktif Manual --}}
                <div class="alert alert-light-primary border d-flex justify-content-between align-items-center mb-4">
                  <div>
                    <label class="form-check-label fw-bold text-dark d-block" for="jadwal_aktif">
                      Status Sistem Pendaftaran Online
                    </label>
                    <small id="jadwal_aktif_desc" class="text-muted">
                      {{ $spmb->jadwal_aktif ?? true ? 'Aktif — Pendaftaran berjalan otomatis sesuai jadwal buka & tutup.' : 'Nonaktif — Pendaftaran ditutup sementara secara manual.' }}
                    </small>
                  </div>
                  <div class="form-check form-switch fs-4 mb-0">
                    <input type="hidden" name="jadwal_aktif" value="0">
                    <input class="form-check-input cursor-pointer" type="checkbox" role="switch" id="jadwal_aktif" name="jadwal_aktif" value="1" onchange="toggleJadwalAktif(this)"
                      {{ old('jadwal_aktif', $spmb->jadwal_aktif ?? true) ? 'checked' : '' }}>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-8 form-group mb-3">
                    <label for="nama" class="form-label">Nama / Judul SPMB</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" id="nama" placeholder="Contoh: SPMB SMK Senopati"
                      value="{{ old('nama', $spmb->nama ?? '') }}">
                    @error('nama')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 form-group mb-3">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                    <input type="text" class="form-control @error('tahun_ajaran') is-invalid @enderror" name="tahun_ajaran" id="tahun_ajaran" placeholder="2026/2027"
                      value="{{ old('tahun_ajaran', $spmb->tahun_ajaran ?? '2026/2027') }}">
                    @error('tahun_ajaran')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                {{-- Pengaturan Jadwal Buka & Tutup --}}
                <div class="row">
                  <div class="col-md-6 form-group mb-3">
                    <label for="tanggal_buka" class="form-label">Waktu Buka Pendaftaran</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                      <input type="text" class="form-control flatpickr-datetime @error('tanggal_buka') is-invalid @enderror" name="tanggal_buka" id="tanggal_buka"
                        placeholder="Pilih tanggal & jam buka" value="{{ old('tanggal_buka', $spmb && $spmb->tanggal_buka ? $spmb->tanggal_buka->format('Y-m-d H:i') : '') }}">
                    </div>
                    @error('tanggal_buka')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 form-group mb-3">
                    <label for="tanggal_tutup" class="form-label">Waktu Tutup Pendaftaran</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-calendar-times"></i></span>
                      <input type="text" class="form-control flatpickr-datetime @error('tanggal_tutup') is-invalid @enderror" name="tanggal_tutup" id="tanggal_tutup"
                        placeholder="Pilih tanggal & jam tutup" value="{{ old('tanggal_tutup', $spmb && $spmb->tanggal_tutup ? $spmb->tanggal_tutup->format('Y-m-d H:i') : '') }}">
                    </div>
                    @error('tanggal_tutup')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="form-group mb-3">
                  <label for="kontak_display" class="form-label">No Telepon / WhatsApp Panitia</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light fw-bold">+62</span>
                    <input type="text" class="form-control @error('kontak') is-invalid @enderror" name="kontak_display" id="kontak_display" placeholder="83xxxxxxxxx" inputmode="numeric"
                      maxlength="13" value="{{ old('kontak') ? ltrim(old('kontak'), '62') : ($spmb ? substr($spmb->kontak, 2) : '') }}">
                    <input type="hidden" name="kontak" id="kontak_hidden" value="{{ old('kontak', $spmb->kontak ?? '') }}">
                  </div>
                  @error('kontak')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Contoh: 83812345678 (tanpa angka 0 di depan)</small>
                </div>

                <div class="form-group mb-3">
                  <label for="keterangan" class="form-label">Pesan Saat Pendaftaran Ditutup <span class="text-muted fw-normal">(Opsional)</span></label>
                  <textarea class="form-control @error('keterangan') is-invalid @enderror" name="keterangan" id="keterangan" rows="3"
                    placeholder="Contoh: Terima kasih atas antusiasme Anda. Pendaftaran SPMB gelombang ini telah ditutup.">{{ old('keterangan', $spmb->keterangan ?? '') }}</textarea>
                  @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group mb-4">
                  <label class="form-label" for="gambar">Poster SPMB</label>
                  <input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar" id="gambar" accept="image/*">
                  @error('gambar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                  @if ($spmb && $spmb->gambar)
                    <small class="text-muted d-block mt-1">*Biarkan kosong jika tidak ingin mengubah poster.</small>
                  @endif
                </div>

                <button type="submit" class="btn btn-primary icon icon-left">
                  <i class="fas fa-save"></i> {{ $spmb ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>

                @if ($spmb)
                  <button type="button" class="btn btn-outline-danger icon icon-left ms-2" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fa-regular fa-trash-can"></i> Hapus Data
                  </button>
                @endif
              </form>
            </div>
          </div>
        </div>

        {{-- Kolom Kanan: Status Live & Preview Poster --}}
        <div class="col-12 col-lg-5">
          {{-- Kartu Ringkasan Status Saat Ini --}}
          @if ($spmb)
            @php
              $now = now();
              if (!$spmb->jadwal_aktif) {
                  $badgeClass = 'bg-secondary';
                  $statusText = 'Nonaktif (Ditutup Manual)';
              } elseif ($spmb->tanggal_buka && $now->lt($spmb->tanggal_buka)) {
                  $badgeClass = 'bg-info text-dark';
                  $statusText = 'Terjadwal (Belum Dibuka)';
              } elseif ($spmb->tanggal_buka && $spmb->tanggal_tutup && $now->between($spmb->tanggal_buka, $spmb->tanggal_tutup)) {
                  $badgeClass = 'bg-success';
                  $statusText = 'Aktif (Formulir Terbuka)';
              } else {
                  $badgeClass = 'bg-danger';
                  $statusText = 'Selesai (Periode Berakhir)';
              }
            @endphp
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="text-muted small fw-semibold">Status Halaman Publik:</span>
                  <span id="status_publik_badge" data-buka="{{ $spmb->tanggal_buka ? $spmb->tanggal_buka->toIso8601String() : '' }}"
                    data-tutup="{{ $spmb->tanggal_tutup ? $spmb->tanggal_tutup->toIso8601String() : '' }}" class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                </div>
                @if ($spmb->tanggal_buka && $spmb->tanggal_tutup)
                  <div class="small text-muted border-top pt-2 mt-2">
                    <div><i class="bi bi-play-circle me-1 text-primary"></i> <strong>Buka:</strong> {{ $spmb->tanggal_buka->translatedFormat('d M Y, H:i') }} WIB</div>
                    <div><i class="bi bi-stop-circle me-1 text-danger"></i> <strong>Tutup:</strong> {{ $spmb->tanggal_tutup->translatedFormat('d M Y, H:i') }} WIB</div>
                  </div>
                @endif
              </div>
            </div>
          @endif

          {{-- Preview Poster --}}
          <div class="card">
            <div class="card-header">
              <h5 class="card-title">Preview Poster</h5>
            </div>
            <div class="card-body text-center">
              @if ($spmb && $spmb->gambar)
                <img src="{{ asset('storage/spmb/' . $spmb->gambar) }}" alt="{{ $spmb->nama }}" class="img-fluid rounded shadow-sm" style="max-height: 450px; object-fit: cover;">
              @else
                <div class="py-5 text-muted">
                  <i class="fas fa-image fa-3x mb-3 d-block"></i>
                  Belum ada poster yang diunggah.
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  {{-- Modal Hapus Data --}}
  @if ($spmb)
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <div class="modal-header border-0 pb-0">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center pb-4 px-4">
            <div class="text-danger mb-3">
              <i class="fas fa-exclamation-triangle fa-3x"></i>
            </div>
            <h4 class="mb-2" id="deleteModalLabel">Hapus Data?</h4>
            <p class="text-muted mb-0">
              Apakah Anda yakin ingin menghapus data <strong>{{ $spmb->nama }}</strong>? <br>
              <span class="text-danger" style="font-size: 0.9em;">Tindakan ini permanen dan tidak dapat dibatalkan.</span>
            </p>
          </div>
          <div class="modal-footer border-0 justify-content-center pt-0 pb-4">
            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
            <form action="{{ route('spmb.destroy', $spmb->id) }}" method="POST" class="m-0">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger px-4">Ya, Hapus Data</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endif
@endsection

@section('js')
  <script src="{{ asset('assets/admin/extensions/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/admin/extensions/flatpickr/l10n/id.js') }}"></script>
  <script>
    // Inisialisasi Flatpickr Tanggal + Jam
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof flatpickr !== 'undefined') {
        flatpickr('.flatpickr-datetime', {
          enableTime: true,
          time_24hr: true,
          dateFormat: 'Y-m-d H:i',
          altInput: true,
          altFormat: 'd F Y, H:i',
        });
      }
    });

    // Loading indicator saat submit
    document.querySelectorAll('form').forEach(function(form) {
      form.addEventListener('submit', function() {
        Swal.fire({
          title: 'Menyimpan Data...',
          text: 'Mohon tunggu, sedang memproses gambar dan pengaturan SPMB.',
          allowOutsideClick: false,
          allowEscapeKey: false,
          showConfirmButton: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
      });
    });

    // Gabungkan input nomor telepon jadi format 62xxxxx
    function bersihkanNomor(value) {
      let angka = value.replace(/\D/g, '');
      if (angka.startsWith('0')) angka = angka.substring(1);
      if (angka.startsWith('62')) angka = angka.substring(2);
      return angka;
    }

    const kontakDisplay = document.getElementById('kontak_display');
    const kontakHidden = document.getElementById('kontak_hidden');

    if (kontakDisplay) {
      kontakDisplay.addEventListener('input', function() {
        const bersih = bersihkanNomor(this.value);
        this.value = bersih;
        kontakHidden.value = bersih ? '62' + bersih : '';
      });
    }

    function updateBadgeStatusPublik(isAktif) {
      const badge = document.getElementById('status_publik_badge');
      if (!badge) return;

      const bukaStr = badge.dataset.buka;
      const tutupStr = badge.dataset.tutup;
      const now = new Date();

      // Reset semua class warna badge Bootstrap
      badge.className = 'badge';

      if (!isAktif) {
        badge.classList.add('bg-secondary');
        badge.textContent = 'Nonaktif (Ditutup Manual)';
        return;
      }

      const tanggalBuka = bukaStr ? new Date(bukaStr) : null;
      const tanggalTutup = tutupStr ? new Date(tutupStr) : null;

      if (tanggalBuka && now < tanggalBuka) {
        badge.classList.add('bg-info', 'text-dark');
        badge.textContent = 'Terjadwal (Belum Dibuka)';
      } else if (tanggalBuka && tanggalTutup && now >= tanggalBuka && now <= tanggalTutup) {
        badge.classList.add('bg-success');
        badge.textContent = 'Aktif (Formulir Terbuka)';
      } else {
        badge.classList.add('bg-danger');
        badge.textContent = 'Selesai (Periode Berakhir)';
      }
    }

    async function toggleJadwalAktif(checkbox) {
      const isChecked = checkbox.checked;
      const desc = document.getElementById('jadwal_aktif_desc');

      checkbox.disabled = true;

      try {
        const response = await fetch("{{ route('spmb.toggle-status') }}", {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            jadwal_aktif: isChecked
          })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
          throw new Error(data.message || 'Gagal memperbarui status.');
        }

        // 1. Perbarui teks keterangan di bawah label saklar
        if (desc) {
          desc.textContent = isChecked ?
            'Aktif — Pendaftaran berjalan otomatis sesuai jadwal buka & tutup.' :
            'Nonaktif — Pendaftaran ditutup sementara secara manual.';
        }

        // 2. Perbarui badge "Status Halaman Publik" di kolom kanan secara langsung
        updateBadgeStatusPublik(isChecked);

        // 3. Tampilkan notifikasi toast ringan
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: data.message,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
          });
        }

      } catch (error) {
        checkbox.checked = !isChecked;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: error.message || 'Terjadi gangguan koneksi saat mengubah status.',
          });
        } else {
          alert('Gagal menyimpan perubahan status.');
        }
      } finally {
        checkbox.disabled = false;
      }
    }
  </script>
@endsection
