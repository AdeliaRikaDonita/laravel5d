@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label>Nama Kategori</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control" placeholder="Contoh: Kucing">
    <small class="text-muted">Slug dibuat otomatis dari nama.</small>
</div>