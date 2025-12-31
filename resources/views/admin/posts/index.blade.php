@extends('layouts.admin')

@section('page-title', 'Manage Posts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="card-title">All Posts</h5>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>New Post
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Comments</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-decoration-none">
                                            {{ Str::limit($post->title, 40) }}
                                        </a>
                                        @if($post->is_featured)
                                            <span class="badge badge-warning ms-2">Featured</span>
                                        @endif
                                    </td>
                                    <td>{{ $post->category->name }}</td>
                                    <td>{{ $post->user->name }}</td>
                                    <td>
                                        @if($post->is_published && $post->status === 'available')
                                            <span class="badge badge-success">Published</span>
                                        @elseif($post->status === 'gifted')
                                            <span class="badge badge-secondary">Archived</span>
                                        @else
                                            <span class="badge badge-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $post->views_count }}</td>
                                    <td>{{ $post->comments_count }}</td>
                                    <td>{{ $post->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('blog.show', $post->slug) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline"
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.posts.edit', $post->id) }}"
                                               class="btn btn-sm btn-outline"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline btn-danger"
                                                    title="Delete"
                                                    onclick="confirmDelete({{ $post->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $post->id }}"
                                                  action="{{ route('admin.posts.delete', $post->id) }}"
                                                  method="POST"
                                                  class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-newspaper fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No posts found.</p>
                                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                                            Create Your First Post
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($posts->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.btn-group .btn {
    border-radius: 4px;
    margin-right: 5px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.badge {
    padding: 4px 8px;
    font-size: 0.75rem;
    font-weight: 500;
}

.table td, .table th {
    vertical-align: middle;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(postId) {
    if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
        document.getElementById('delete-form-' + postId).submit();
    }
}
</script>
@endpush
@endsection
