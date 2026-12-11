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
    <label>Kategori</label>
    <select name="category_id" class="form-control">
        <option value="">-- Pilih kategori --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ old('category_id', $pet->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Nama Hewan</label>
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
            <label>Jenis Kelamin</label>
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
    <label>Deskripsi</label>
    <textarea name="description" rows="4" class="form-control">{{ old('description', $pet->description ?? '') }}</textarea>
</div>