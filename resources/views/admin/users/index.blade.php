@extends('layouts.admin')

@section('page-title', 'Manage users')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="card-title">All Users</h5>
              
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                   
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                   
                                     <td>{{ $user->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline btn-danger"
                                                    title="Delete"
                                                    {{-- onclick="confirmDelete({{ $user->id }})" --}}
                                                    
                                                    >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $user->id }}"
                                                  action="{{ route('admin.users.delete', $user->id) }}"
                                                  method="user"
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
                                        <p class="text-muted">No users found.</p>
                                      
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $users->links() }}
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
function confirmDelete(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        document.getElementById('delete-form-' + userId).submit();
    }
}
</script>
@endpush
@endsection
