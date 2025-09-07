<style>
    #tableSPM_filter {
        float: right;
    }

    #tableSPM_paginate {
        float: right;
    }
</style>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/compiled/css/table-datatable-jquery.css">


<script src="<?php echo base_url(); ?>assets/extensions/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
<script src="<?php echo base_url(); ?>assets/static/js/pages/datatables.js"></script>

<div class="content-wrapper container">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar SP2D</h3>
                    <p class="text-subtitle text-muted">
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data SP2D</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Basic Tables start -->
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title float-end">
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fa fa-upload"></i> Import CSV
                    </button>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="tableSPM">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No SP2D</th>
                                <th>Tanggal SP2D</th>
                                <th>No SPM</th>
                                <th>Tanggal SPM</th>
                                <th>Jenis SPM</th>
                                <th>Uraian SPM</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

    </section>
    <!-- Basic Tables end -->
    <!-- Modal Upload -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?php echo site_url('sp2d/import_csv'); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Import Data CSV</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="file_csv" class="form-label">Pilih File CSV</label>
                            <input type="file" name="file_csv" id="file_csv" class="form-control" accept=".csv" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end modal -->
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="uploadForm" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="no_spm" id="no_spm">
                    <div class="mb-3">
                        <label for="file_pdf" class="form-label">Pilih File PDF</label>
                        <input type="file" class="form-control" name="file_pdf" id="file_pdf" accept="application/pdf" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Upload</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>



<script>
    $(document).ready(function() {
        var table = $('#tableSPM').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?php echo site_url('sp2d/get_data') ?>",
                "type": "POST"
            },
            "columns": [{
                    "data": 0
                }, // No
                {
                    "data": 1
                }, // No SP2D
                {
                    "data": 2
                }, // Tgl SP2D
                {
                    "data": 3
                }, // No SPM
                {
                    "data": 4
                }, // Tgl SPM
                {
                    "data": 5
                }, // Jenis SPM
                {
                    "data": 6
                }, // Uraian
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let no_spm = row[3]; // no_spm
                        let file_pdf = row[7]; // file_pdf

                        if (!file_pdf || file_pdf === '') {
                            // Jika belum ada file
                            return `
                            <button class="btn btn-sm btn-primary upload-btn" 
                                    data-no_spm="${no_spm}">
                                <i class="fa fa-upload"></i> Upload PDF
                            </button>`;
                        } else {
                            // Jika sudah ada file
                            return `
                            <a href="<?php echo base_url('uploads/pdf/'); ?>${file_pdf}" 
                            target="_blank" class="btn btn-sm btn-success">
                            <i class="fa fa-file-pdf"></i> Arsip PDF
                            </a>
                            <button class="btn btn-sm btn-danger delete-btn" 
                                    data-no_spm="${no_spm}">
                                <i class="fa fa-trash"></i> Hapus Arsip
                            </button>`;
                        }
                    }
                }
            ]
        });

        // Reload DataTable setelah modal Import CSV ditutup
        var importModal = document.getElementById('importModal');
        importModal.addEventListener('hidden.bs.modal', function() {
            table.ajax.reload();
        });

        // Klik tombol Upload PDF
        $(document).on('click', '.upload-btn', function() {
            let no_spm = $(this).data('no_spm');
            $('#no_spm').val(no_spm);
            $('#uploadModal').modal('show');
        });

        // Submit form upload PDF
        $('#uploadForm').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "<?php echo site_url('sp2d/upload_pdf'); ?>",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    try {
                        let result = JSON.parse(res);
                        if (result.status === 'success') {
                            alert('Upload berhasil');
                        } else {
                            alert('Gagal upload: ' + result.msg);
                        }
                    } catch (err) {
                        alert('Respon server tidak valid');
                    }
                    $('#uploadModal').modal('hide');
                    table.ajax.reload();
                },
                error: function() {
                    alert("Terjadi kesalahan saat upload");
                }
            });
        });
    });
    // Klik tombol Delete PDF
    $(document).on('click', '.delete-btn', function() {
        if (confirm("Yakin ingin menghapus file PDF ini?")) {
            let no_spm = $(this).data('no_spm');

            $.ajax({
                url: "<?php echo site_url('sp2d/delete_pdf/'); ?>" + no_spm,
                type: "POST",
                data: {
                    no_spm: no_spm
                },
                success: function(res) {
                    try {
                        let result = JSON.parse(res);
                        if (result.status === 'success') {
                            alert('File berhasil dihapus');
                        } else {
                            alert('Gagal hapus: ' + result.msg);
                        }
                    } catch (err) {
                        alert('Respon server tidak valid');
                    }
                    $('#tableSPM').DataTable().ajax.reload();
                },
                error: function() {
                    alert("Terjadi kesalahan saat hapus");
                }
            });
        }
    });
</script>