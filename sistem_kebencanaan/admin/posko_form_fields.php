<div class="mb-3">
    <label class="form-label">Nama Posko</label>
    <input type="text" name="nama" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Wilayah</label>
    <input type="text" name="wilayah" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2" required></textarea>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Latitude</label>
        <input type="text" name="lat" class="form-control" placeholder="-6.2000" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Longitude</label>
        <input type="text" name="lng" class="form-control" placeholder="106.8166" required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" min="0" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Terisi</label>
        <input type="number" name="terisi" class="form-control" min="0" value="0" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Kontak</label>
    <input type="text" name="kontak" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Penanggung Jawab</label>
    <input type="text" name="penanggung_jawab" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Fasilitas</label>
    <input type="text" name="fasilitas" class="form-control" placeholder="Dapur umum, air bersih, tenaga medis" required>
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option>Aktif</option>
        <option>Hampir Penuh</option>
        <option>Penuh</option>
        <option>Tidak Aktif</option>
    </select>
</div>
