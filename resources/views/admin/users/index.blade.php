<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
</head>

<body>

    <h1>All Registered Users</h1>
    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif
    
    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @forelse($users as $user)

            <div style="border:1px solid #ccc; padding:15px; margin-bottom:10px;">

                <h3>{{ $user->name }}</h3>

                <p>Email: {{ $user->email }}</p>

                <p>Role: {{ ucfirst($user->role) }}</p>

                <p>
                    Status:
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </p>
        <form method="POST" action="{{ route('admin.users.updateStatus', $user->id) }}">
            @csrf
            @method('PATCH')

            <button type="submit">
                {{ $user->is_active ? 'Deactivate' : 'Activate' }} Account
            </button>
        </form>
            </div>

    @empty

    <p>No users found.</p>

    @endforelse

    {{ $users->links() }}

</body>

</html>
