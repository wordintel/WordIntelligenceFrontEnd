@extends('layouts.admin')

@section('page-title', 'Edit Post')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="card-title">Edit Post: {{ $post->title }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-outline">
                        <i class="fas fa-eye me-2"></i>View
                    </a>
                    <a href="{{ route('admin.posts') }}" class="btn btn-outline">
                        <i class="fas fa-arrow-left me-2"></i>Back to Posts
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title" class="form-label">Post Title *</label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $post->title) }}"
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
                                          placeholder="Write your post content here...">{{ old('description', $post->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug" class="form-label">Slug (URL)</label>
                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       value="{{ old('slug', $post->slug) }}"
                                       placeholder="auto-generated-slug">
                                <small class="text-muted">Leave empty to auto-generate from title.</small>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Current Image -->
                            <div class="form-group">
                                <label class="form-label">Current Featured Image</label>
                                @if($post->photo->count() > 0)
                                    <div class="mb-3">
                                        <img src="{{ $post->featured_image_url }}"
                                             alt="{{ $post->title }}"
                                             class="img-fluid rounded border"
                                             style="max-height: 150px;">
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="remove_featured_image"
                                               id="remove_featured_image"
                                               value="1">
                                        <label class="form-check-label text-danger" for="remove_featured_image">
                                            Remove current image
                                        </label>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>No featured image set.
                                    </div>
                                @endif
                            </div>

                            <!-- New Featured Image -->
                            <div class="form-group">
                                <label for="featured_image" class="form-label">New Featured Image</label>
                                <input type="file"
                                       name="featured_image"
                                       id="featured_image"
                                       class="form-control @error('featured_image') is-invalid @enderror"
                                       accept="image/*">
                                <small class="text-muted">Leave empty to keep current image.</small>
                                @error('featured_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="form-group">
                                <label for="category_id" class="form-label">Category *</label>
                                <select name="category_id"
                                        id="category_id"
                                        class="form-control @error('category_id') is-invalid @enderror"
                                        required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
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
                                               {{ old('status', $post->status) === 'available' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_available">
                                            Available
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="status"
                                               id="status_gifted"
                                               value="gifted"
                                               {{ old('status', $post->status) === 'gifted' ? 'checked' : '' }}>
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
                                           {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_published">
                                        Published
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_featured"
                                           id="is_featured"
                                           value="1"
                                           {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        Featured Post
                                    </label>
                                </div>
                            </div>

                            <!-- City (Tags) -->
                            <div class="form-group">
                                <label for="city" class="form-label">Tags</label>
                                <input type="text"
                                       name="city"
                                       id="city"
                                       class="form-control @error('city') is-invalid @enderror"
                                       value="{{ old('city', $post->city) }}"
                                       placeholder="e.g., faith, word, prayer">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Stats -->
                            <div class="form-group">
                                <label class="form-label">Post Statistics</label>
                                <div class="p-3 bg-light rounded">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Views:</span>
                                        <strong>{{ $post->views_count }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Comments:</span>
                                        <strong>{{ $post->comments_count }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Created:</span>
                                        <strong>{{ $post->created_at->format('M d, Y') }}</strong>
                                    </div>
                                    @if($post->published_at)
                                    <div class="d-flex justify-content-between">
                                        <span>Published:</span>
                                        <strong>{{ $post->published_at->format('M d, Y') }}</strong>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>Update Post
                        </button>
                        <button type="button"
                                class="btn btn-danger ms-2"
                                onclick="confirmDelete()">
                            <i class="fas fa-trash me-2"></i>Delete Post
                        </button>
                        <a href="{{ route('admin.posts') }}" class="btn btn-outline ms-2">
                            Cancel
                        </a>
                    </div>
                </form>

                <form id="delete-form"
                      action="{{ route('admin.posts.delete', $post->id) }}"
                      method="POST"
                      class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
        document.getElementById('delete-form').submit();
    }
}

// Auto-generate slug from title
document.getElementById('title').addEventListener('input', function() {
    const slugField = document.getElementById('slug');
    if (!slugField.value) {
        const slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugField.value = slug;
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
