@extends('layouts.admin')

@section('page-title', 'Create New Post')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="card-title">Create New Post</h5>
                <a href="{{ route('admin.posts') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left me-2"></i>Back to Posts
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title" class="form-label">Post Title *</label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title') }}"
                                       required
                                       placeholder="Enter post title">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description" class="form-label">Content *</label>
                                <textarea name="description"
                                          id="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="15"
                                          required
                                          placeholder="Write your post content here...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="excerpt" class="form-label">Excerpt (Optional)</label>
                                <textarea name="excerpt"
                                          id="excerpt"
                                          class="form-control @error('excerpt') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Short excerpt for preview...">{{ old('excerpt') }}</textarea>
                                <small class="text-muted">Leave empty to auto-generate from content.</small>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Category -->
                            <div class="form-group">
                                <label for="category_id" class="form-label">Category *</label>
                                <select name="category_id"
                                        id="category_id"
                                        class="form-control @error('category_id') is-invalid @enderror"
                                        required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="status"
                                               id="status_available"
                                               value="available"
                                               checked>
                                        <label class="form-check-label" for="status_available">
                                            Available
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="status"
                                               id="status_gifted"
                                               value="gifted">
                                        <label class="form-check-label" for="status_gifted">
                                            Archived
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Publish Settings -->
                            <div class="form-group">
                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_published"
                                           id="is_published"
                                           value="1"
                                           checked>
                                    <label class="form-check-label" for="is_published">
                                        Publish Immediately
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_featured"
                                           id="is_featured"
                                           value="1">
                                    <label class="form-check-label" for="is_featured">
                                        Mark as Featured Post
                                    </label>
                                </div>
                            </div>

                            <!-- City (Tags) -->
                            <div class="form-group">
                                <label for="city" class="form-label">Tags (Optional)</label>
                                <input type="text"
                                       name="city"
                                       id="city"
                                       class="form-control @error('city') is-invalid @enderror"
                                       value="{{ old('city') }}"
                                       placeholder="e.g., faith, word, prayer">
                                <small class="text-muted">Separate tags with commas.</small>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Featured Image -->
                            <div class="form-group">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input type="file"
                                       name="featured_image"
                                       id="featured_image"
                                       class="form-control @error('featured_image') is-invalid @enderror"
                                       accept="image/*">
                                <small class="text-muted">Max size: 2MB. Supported: JPG, PNG, GIF.</small>
                                @error('featured_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <img src="" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                                </div>
                            </div>

                            <!-- Additional Images -->
                            <div class="form-group">
                                <label for="additional_images" class="form-label">Additional Images</label>
                                <input type="file"
                                       name="additional_images[]"
                                       id="additional_images"
                                       class="form-control"
                                       accept="image/*"
                                       multiple>
                                <small class="text-muted">You can select multiple images.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>Create Post
                        </button>
                        <a href="{{ route('admin.posts') }}" class="btn btn-outline ms-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Image preview for featured image
document.getElementById('featured_image').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.querySelector('img').src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Auto-generate excerpt from content
document.getElementById('description').addEventListener('input', function() {
    const excerptField = document.getElementById('excerpt');
    if (!excerptField.value && this.value.length > 0) {
        const content = this.value.replace(/<[^>]*>/g, ''); // Remove HTML tags
        const excerpt = content.substring(0, 150) + (content.length > 150 ? '...' : '');
        excerptField.value = excerpt;
    }
});

// Character count for title
document.getElementById('title').addEventListener('input', function() {
    const charCount = this.value.length;
    const maxLength = 255;

    if (!this.nextElementSibling.classList.contains('char-count')) {
        const counter = document.createElement('small');
        counter.className = 'char-count text-muted';
        this.parentNode.appendChild(counter);
    }

    this.nextElementSibling.textContent = `${charCount}/${maxLength} characters`;
});
</script>
@endpush
@endsection
