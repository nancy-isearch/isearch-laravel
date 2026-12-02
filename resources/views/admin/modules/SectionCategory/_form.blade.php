{{-- Shared create/edit form for a section category --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="af-card">
    <div class="af-card__head">
        <h4 class="af-card__title">Category Details</h4>
    </div>
    <div class="af-card__body">
        <div class="row">
            <div class="col-md-5 af-field">
                <label for="catName">Name <span class="text-danger">*</span></label>
                <input type="text"
                       id="catName"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       data-af-label="Name"
                       required
                       maxlength="100"
                       placeholder="e.g. Hero, Testimonials"
                       value="{{ old('name', $category->name) }}"
                       @if($category->exists && $category->isProtected()) readonly title="Built-in category - can't be renamed" @endif>
                @if($category->exists && ! $category->isProtected())
                    <small class="text-muted d-block mt-1">Renaming also updates the sections in this category.</small>
                @endif
                @error('name')
                    <div class="af-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 af-field">
                <label>Badge Colour <span class="text-danger">*</span></label>
                <select name="color" id="categoryColor" class="at-select2-native" required data-af-label="Badge Colour">
                    @foreach(\App\Models\SectionCategory::COLORS as $value => $label)
                        <option value="{{ $value }}" {{ old('color', $category->color) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-1">Preview: <span id="colorPreview" class="badge px-2 py-1">{{ old('name', $category->name) ?: 'Category' }}</span></small>
                @error('color')
                    <div class="af-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 af-field">
                <label for="catOrder">Display Order</label>
                <input type="number"
                       id="catOrder"
                       name="sort_order"
                       class="form-control @error('sort_order') is-invalid @enderror"
                       min="0"
                       value="{{ old('sort_order', $category->sort_order) }}">
                <small class="text-muted d-block mt-1">Lower numbers show first</small>
                @error('sort_order')
                    <div class="af-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="af-actions-inline">
            <button type="submit" class="at-btn at-btn--primary">{{ $category->exists ? 'Update' : 'Submit' }}</button>
            <a href="{{ route('section-categories.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('categoryColor');
        const preview = document.getElementById('colorPreview');
        const nameInput = document.getElementById('catName');
        function paint() {
            const color = select.value;
            preview.className = 'badge px-2 py-1 bg-' + color + (color === 'warning' ? ' text-dark' : ' text-white');
            preview.textContent = (nameInput.value || '').trim() || 'Category';
        }
        if (window.jQuery && jQuery.fn.select2) {
            jQuery(select).select2({ width: '100%', minimumResultsForSearch: 0 });
            jQuery(select).on('change', paint);
        } else {
            select.addEventListener('change', paint);
        }
        nameInput.addEventListener('input', paint);
        paint();
    })();
</script>
@endpush
