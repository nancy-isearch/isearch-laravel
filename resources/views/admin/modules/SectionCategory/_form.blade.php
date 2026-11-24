{{-- Shared create/edit form for a section category --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card-style mb-30">
    <h4 class="mb-25">Category Details</h4>
    <div class="row">
        <div class="col-md-5 mb-3">
            <label>Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required maxlength="100"
                   value="{{ old('name', $category->name) }}"
                   @if($category->exists && $category->isProtected()) readonly title="Built-in category - can't be renamed" @endif>
            @if($category->exists && ! $category->isProtected())
                <small class="text-muted">Renaming also updates the sections in this category.</small>
            @endif
        </div>
        <div class="col-md-4 mb-3">
            <label>Badge Colour <span class="text-danger">*</span></label>
            <select name="color" id="categoryColor" class="form-select" required>
                @foreach(\App\Models\SectionCategory::COLORS as $value => $label)
                    <option value="{{ $value }}" {{ old('color', $category->color) === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <small class="text-muted">Preview: <span id="colorPreview" class="badge px-2 py-1">{{ old('name', $category->name) ?: 'Category' }}</span></small>
        </div>
        <div class="col-md-3 mb-3">
            <label>Display Order</label>
            <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $category->sort_order) }}">
            <small class="text-muted">Lower numbers show first</small>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">{{ $category->exists ? 'Update Category' : 'Save Category' }}</button>
</div>

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('categoryColor');
        const preview = document.getElementById('colorPreview');
        const nameInput = document.querySelector('input[name="name"]');
        function paint() {
            const color = select.value;
            preview.className = 'badge px-2 py-1 bg-' + color + (color === 'warning' ? ' text-dark' : ' text-white');
            preview.textContent = nameInput.value.trim() || 'Category';
        }
        select.addEventListener('change', paint);
        nameInput.addEventListener('input', paint);
        paint();
    })();
</script>
@endpush
