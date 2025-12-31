@extends('layouts.admin')

@section('page-title', 'Manage Comments')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="card-title">All Comments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Comment</th>
                                <th>Post</th>
                                <th>Replies</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($comments as $comment)
                                <tr>
                                    <td>{{ $comment->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-small me-2">
                                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong>{{ $comment->user->name }}</strong>
                                                @if($comment->user->is_admin)
                                                    <span class="badge badge-primary ms-2">Admin</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ Str::limit($comment->content, 60) }}
                                        @if($comment->parent_id)
                                            <span class="badge badge-secondary ms-2">Reply</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('blog.show', $comment->listing->slug) }}"
                                           target="_blank"
                                           class="text-decoration-none">
                                            {{ Str::limit($comment->listing->title, 30) }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($comment->replies_count > 0)
                                            <span class="badge badge-info">{{ $comment->replies_count }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $comment->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('blog.show', $comment->listing->slug) }}#comment-{{ $comment->id }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline"
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline btn-danger"
                                                    onclick="confirmDelete({{ $comment->id }})"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $comment->id }}"
                                                  action="{{ route('admin.comments.delete', $comment->id) }}"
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
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No comments found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($comments->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $comments->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(commentId) {
    if (confirm('Are you sure you want to delete this comment? This action cannot be undone.')) {
        document.getElementById('delete-form-' + commentId).submit();
    }
}
</script>
@endpush
@endsection
