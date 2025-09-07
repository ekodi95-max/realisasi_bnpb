<form action="<?php echo site_url('spm/import_csv'); ?>" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Pilih File CSV</label>
        <input type="file" name="file_csv" class="form-control" accept=".csv" required>
    </div>
    <button type="submit" class="btn btn-success">Upload</button>
</form>