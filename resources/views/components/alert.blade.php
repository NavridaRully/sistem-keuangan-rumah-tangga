<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    // Alert Sukses
    @if (session('success'))
        Toast.fire({
            icon: 'success',
            title: @json(session('success'))
        });
    @endif

    // Alert Info
    @if (session('info'))
        Toast.fire({
            icon: 'info',
            title: @json(session('info'))
        });
    @endif

    // Alert Error Umum
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: @json(session('error')),
            confirmButtonColor: '#059669'
        });
    @endif

    // Alert Validasi Form Gagal
    @if ($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Periksa Kembali Input Anda',
            html: `<ul style="text-align: left; margin-left: 1rem; list-style-type: disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>`,
            confirmButtonColor: '#059669'
        });
    @endif

    // Alert Fitur dalam Pengembangan (Pengganti 404 sementara)
    function alertDalamProses(event, namaFitur) {
        if (event) event.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Fitur Sedang Dalam Proses',
            text: 'Modul "' + namaFitur + '" sedang dalam tahap pengembangan dan akan segera tersedia.',
            confirmButtonColor: '#059669',
            confirmButtonText: 'Mengerti'
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Konfirmasi Hapus Data
        document.querySelectorAll('.form-hapus').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Konfirmasi Logout
        document.querySelectorAll('.form-logout').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Keluar dari akun?',
                    text: 'Sesi Anda akan diakhiri.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#059669',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>