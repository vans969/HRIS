<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Bootstrap lokal -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Account Management System</title>
    <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/customs/css/style.css') ?>">
    <link rel="icon" type="image/x-icon" href="https://safety.solar-archipelago.id/assets-back/sesna.svg">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        /* Chrome, Safari, Edge */
        ::-webkit-scrollbar {
            display: none;
        }

        /* Firefox */
        * {
            scrollbar-width: none;
        }

        .line-class {
            color: rgba(255, 255, 255, 0.4)
        }

        /* use this class for title and sub title in every start menu */
        .title {
            font-weight: 700;
            font-style: Bold;
            font-size: 38px;
            line-height: 100%;
            letter-spacing: -2%;

        }

        .sub-title {
            font-weight: 500;
            font-style: Medium;
            font-size: 16px;
            line-height: 100%;
            letter-spacing: -2%;
        }

        .title-sub-1 {
            font-weight: 700;
            font-style: Bold;
            font-size: 24px;
            line-height: 100%;
            letter-spacing: 0%;
        }

        .sub-title-1 {
            font-weight: 500;
            font-style: Medium;
            font-size: 16px;
            line-height: 100%;
            letter-spacing: -2%;

        }

        /* end of use */
    </style>


</head>

<body>
    <style>
        /* =======================
   WRAPPER EDITOR
======================= */
        .note-editor.note-frame {
            background: #111115 !important;
            border: 1px solid #2a2a2d !important;
            border-radius: 8px !important;
            color: #ffffff !important;
        }

        /* =======================
   TOOLBAR
======================= */
        .note-toolbar {
            background: #151418 !important;
            border-bottom: 1px solid #DEE6ED1A !important;
        }

        /* Hapus border pada button */
        .note-toolbar .note-btn {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            color: #fff !important;
        }

        /* Hover effect */
        .note-toolbar .note-btn:hover {
            background: #1d1c20 !important;
        }

        /* Icon warna putih */
        .note-toolbar .note-btn .note-icon {
            color: #ffffff !important;
        }

        /* =======================
   EDITOR AREA
======================= */
        .note-editable {
            background: #111115 !important;
            color: #f0f0f0 !important;
        }

        .note-placeholder {
            color: #666 !important;
        }

        /* Hilangkan border fokus */
        .note-editor.note-frame.focused {
            border-color: #3a3a3a !important;
        }


        .swal2-popup-custom {
            border-radius: 16px !important;
            padding: 25px 20px !important;
        }

        .swal2-confirm-custom {
            background-color: #ff3366 !important;
            color: #fff !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            padding: 8px 20px !important;
            margin: 8px;
            transition: 0.3s;
        }

        .swal2-confirm-custom:hover {
            background-color: #ff4d7a !important;
        }

        .swal2-confirmdone-custom {
            background-color: #17B26A !important;
            color: #fff !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            padding: 8px 20px !important;
            margin: 8px;
            transition: 0.3s;
        }

        .swal2-confirmdone-custom:hover {
            background-color: #17B26A !important;
        }

        .swal2-cancel-custom {
            background-color: #2e2e3f !important;
            color: #fff !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            padding: 8px 20px !important;
            margin: 8px;
            transition: 0.3s;
        }

        .swal2-cancel-custom:hover {
            background-color: #3a3a4f !important;
        }

        .btn-cancel {
            background-color: transparent;
            border: none;
            color: #C8C8C8;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 16px;
            border-radius: 6px;
            transition: 0.2s ease;
        }

        .btn-cancel:hover {
            color: #ffffff;
            background-color: #1E1E1E;
        }

        .btn-submit {
            background-color: #2C65EB;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 18px;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .btn-submit:hover {
            background-color: #1E4FCA;
        }



        /* =====================================================
   MOBILE LAYOUT
===================================================== */
        @media (max-width: 768px) {

            html,
            body {
                width: 100%;
                overflow-x: hidden;
            }

            .wrapper {
                width: 100%;
                min-width: 0;
            }

            .main {
                width: 100% !important;
                min-width: 0 !important;
                margin-left: 0 !important;
            }

            main.content {
                width: 100%;
                padding: 16px 12px !important;
            }

            main.content .container-fluid {
                width: 100%;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>

    <div class="wrapper">
        <?php echo $this->include('layout/sidebar') ?>
        <div class="main<?= !empty($isHrisDashboard) ? ' hris-dashboard-page' : '' ?>" style="background-color: #0B0B0D;">
            <?php
            $uri = service('uri')->getPath();
            echo $this->include('layout/navbar');

            ?>
            <main class="content px-3 py-4" style="background-color: #0B0B0D;">
                <div class="container-fluid">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>

        </div>
    </div>
    <!-- Bootstrap JS lokal -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.js') ?>"></script>
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.js') ?>"></script>
    <script src="<?= base_url('public/assets/customs/js/script.js') ?>"></script>
    <!-- <script src="<?= base_url('assets-back/libs/') ?>sweetalert2/sweetalert2.all.min.js"></script> -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- <script src="<?= base_url('public/assets/libs/') ?>sweetalert2/sweetalert2.all.min.js"></script> -->
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- caledar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        $(document).ready(function() {

            var table = $('#table-login-log').DataTable({
                pageLength: 5,
                lengthChange: false,
                info: false,
                searching: true,
                ordering: false,
                paging: true,
                dom: 'rtp',

                language: {
                    paginate: {
                        previous: 'Previous',
                        next: 'Next'
                    }
                }
            });

            $('.input-group input').on('keyup', function() {
                table.search(this.value).draw();
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            $('[id="notes"]').summernote({
                placeholder: 'Input...',
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['undo', 'redo']]
                ]
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#purpose').summernote({
                placeholder: 'Input...',
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['undo', 'redo']]
                ]
            });
        });
    </script>

    <script>
        $('.tombol-konfirmasi').on('click', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            const data = $(this).data('flashdata');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This action will proceed with your confirmation.',
                icon: 'question',
                background: '#1e1e2f', // Dark background
                color: '#ffffff', // Text color
                showCancelButton: true,
                confirmButtonColor: '#00c896', // Teal confirm
                cancelButtonColor: '#ff4d4d', // Red cancel
                confirmButtonText: '<i class="bi bi-check-circle"></i> Yes, proceed',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Cancel',
                customClass: {
                    popup: 'swal2-dark',
                    title: 'swal2-title-custom',
                    confirmButton: 'swal2-confirm-custom',
                    cancelButton: 'swal2-cancel-custom'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    </script>


    <script>
        $(document).on('click', '.btn-delete-confirm', function(e) {
            e.preventDefault();

            const href = $(this).attr('href');
            const title = $(this).data('title') || "Delete Data";
            const message = $(this).data('message') || "Are you sure you want to delete this data?";

            Swal.fire({
                title: `<div style="color:#fff; font-weight:600; font-size:22px;">${title}</div>`,
                html: `
            <div style="color:#b0b3b8; font-size:15px; margin-top:8px;">
                ${message}
            </div>
        `,
                background: '#101015',
                color: '#fff',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete!',
                cancelButtonText: 'Cancel',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'swal2-confirm-custom',
                    cancelButton: 'swal2-cancel-custom',
                },
                imageUrl: '<?= base_url("public/icon/permit/ic-warning.svg") ?>',
                imageWidth: 90,
                imageHeight: 90
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    </script>

    <script>
        $(document).on('click', '.btn-ams-status', function(e) {
            e.preventDefault();

            const href = $(this).attr('href');
            const name = $(this).attr('data-name');
            const action = $(this).attr('data-action');

            const isActivate = action === 'activate';

            const title = isActivate ? 'Active Account' : 'Deactive Account';
            const actionText = isActivate ? 'activate' : 'deactivate';

            const iconUrl = isActivate ?
                '<?= base_url("icon/VendorMS/ic-cheklis.svg") ?>' :
                '<?= base_url("public/icon/permit/ic-warning.svg") ?>';

            Swal.fire({
                title: `<div style="color:#fff; font-weight:600; font-size:22px;">${title}</div>`,
                html: `
                <div style="color:#fff; font-size:13px; margin-top:8px;">
                    You're going to ${actionText} account
                    <span class="ams-account-name"></span>.
                    Are you sure?
                </div>
            `,
                background: '#101015',
                color: '#fff',
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm',
                cancelButtonText: 'Cancel, Keep It.',
                buttonsStyling: false,
                customClass: {
                    confirmButton: isActivate ? 'swal2-confirmdone-custom' : 'swal2-confirm-custom',
                    cancelButton: 'swal2-cancel-custom'
                },
                imageUrl: iconUrl,
                imageWidth: 90,
                imageHeight: 90,
                didOpen: function(popup) {
                    popup.querySelector('.ams-account-name').textContent = '"' + (name || '') + '"';
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    </script>

    <?php if (session()->getFlashdata('messageAlert')) : ?>
        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?= session()->getFlashdata('messageAlert') ?>
        </script>
    <?php endif; ?>
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('[id="notes"]').summernote({
                placeholder: 'Input...',
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['undo', 'redo']]
                ]
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function(el) {
                new bootstrap.Popover(el);
            });

            document.querySelectorAll('.assignment-confirm-action').forEach(function(button) {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const form = button.closest('form');
                    Swal.fire({
                        title: button.dataset.title,
                        text: button.dataset.message + ' Make sure everything is correct before continuing.',
                        icon: 'success',
                        iconColor: '#17B26A',
                        background: '#101015',
                        color: '#fff',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Confirm',
                        cancelButtonText: 'Cancel',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'swal2-confirmdone-custom',
                            cancelButton: 'swal2-cancel-custom'
                        }
                    }).then(function(result) {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });
    </script>

</body>


</html>
