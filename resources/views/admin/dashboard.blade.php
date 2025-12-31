@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Posts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_posts'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Published Posts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['published_posts'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_users'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Comments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_comments'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Posts & Comments -->
    <div class="row">
        <!-- Recent Posts -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card ">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Posts</h6>
                    <a href="{{ route('admin.posts') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_posts'] as $post)
                                <tr>
                                    <td>
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank">
                                            {{ Str::limit($post->title, 30) }}
                                        </a>
                                    </td>
                                    <td>{{ $post->category->name }}</td>
                                    <td>
                                        @if($post->is_published)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $post->created_at->format('M d') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card ">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Comments</h6>
                    <a href="{{ route('admin.comments') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Comment</th>
                                    <th>Post</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_comments'] as $comment)
                                <tr>
                                    <td>{{ $comment->user->name }}</td>
                                    <td>{{ Str::limit($comment->content, 30) }}</td>
                                    <td>
                                        <a href="{{ route('blog.show', $comment->listing->slug) }}" target="_blank">
                                            {{ Str::limit($comment->listing->title, 20) }}
                                        </a>
                                    </td>
                                    <td>{{ $comment->created_at->format('M d') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.admin-card {
    transition: transform 0.3s;
}

.admin-card:hover {
    transform: translateY(-5px);
}

.card .card-header {
    background: rgba(0,0,0,0.03);
    border-bottom: 1px solid rgba(0,0,0,0.125);
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,0.03);
}

.badge {
    font-size: 0.75em;
    padding: 0.35em 0.65em;
}

/* Dark mode admin styles */
.dark-mode .card {
    background: #2d3748;
    border-color: #4a5568;
}

.dark-mode .card-header {
    background: rgba(255,255,255,0.05);
    border-bottom-color: #4a5568;
    color: white;
}

.dark-mode .table {
    color: #e2e8f0;
}

.dark-mode .table-hover tbody tr:hover {
    background-color: rgba(255,255,255,0.05);
}

.dark-mode .text-gray-800 {
    color: #e2e8f0 !important;
}

.dark-mode .border-left-primary {
    border-left-color: #4299e1 !important;
}

.dark-mode .border-left-success {
    border-left-color: #48bb78 !important;
}

.dark-mode .border-left-info {
    border-left-color: #0bc5ea !important;
}

.dark-mode .border-left-warning {
    border-left-color: #ed8936 !important;
}
</style>
@endpush
@endsection
