@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 pl-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" class="form-control">
                <option value="">-- Pilih kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id', $pet->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nama hewan</label>
            <input type="text" name="name" value="{{ old('name', $pet->name ?? '') }}" class="form-control">
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Umur (tahun)</label>
                    <input type="number" name="age" min="0" value="{{ old('age', $pet->age ?? '') }}" class="form-control">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Jenis kelamin</label>
                    <select name="gender" class="form-control">
                        <option value="Jantan" {{ old('gender', $pet->gender ?? '') == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                        <option value="Betina" {{ old('gender', $pet->gender ?? '') == 'Betina' ? 'selected' : '' }}>Betina</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="available" {{ old('status', $pet->status ?? 'available') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="adopted" {{ old('status', $pet->status ?? '') == 'adopted' ? 'selected' : '' }}>Sudah diadopsi</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Biaya adopsi</label>
            <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                <input type="number" name="price" min="0" step="1000" value="{{ old('price', $pet->price ?? 0) }}" class="form-control">
            </div>
            <small class="text-muted">Isi 0 jika adopsi gratis.</small>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $pet->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>Foto hewan</label>
            <div id="previewBox" class="text-center mb-2 p-2" style="border:1px dashed #bbf7d0;border-radius:12px;background:#f0fdf4;min-height:200px;display:flex;align-items:center;justify-content:center">
                @if(!empty($pet->image))
                    <img id="previewImg" src="{{ $pet->image_url }}" class="img-fluid rounded" style="max-height:240px" alt="">
                @else
                    <div id="previewEmpty" class="text-muted"><i class="fas fa-image fa-2x d-block mb-2" style="color:#86efac"></i>Belum ada foto</div>
                    <img id="previewImg" class="img-fluid rounded" style="max-height:240px;display:none" alt="">
                @endif
            </div>
            <input type="file" name="image" id="imageInput" accept="image/png,image/jpeg,image/webp" class="form-control-file">
            <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

            @if(!empty($pet->image))
                <div class="custom-control custom-checkbox mt-2">
                    <input type="checkbox" class="custom-control-input" id="removeImage" name="remove_image" value="1">
                    <label class="custom-control-label" for="removeImage">Hapus foto saat ini</label>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function (e) {
        var file = e.target.files[0];
        if (!file) return;
        var img = document.getElementById('previewImg');
        var empty = document.getElementById('previewEmpty');
        img.src = URL.createObjectURL(file);
        img.style.display = 'block';
        if (empty) empty.style.display = 'none';
    });
</script>
@endpush