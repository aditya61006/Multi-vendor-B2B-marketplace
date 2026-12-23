<!DOCTYPE html>
<html>

<head>
    <title>Manage Sellers</title>
</head>

<body>

    <h1>Manage Sellers</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @foreach($companies as $company)

        <div style="border: 1px solid #ccc; padding: 15px; margin: 10px;">

            <h3>{{ $company->company_name }}</h3>

            <p>Owner: {{ $company->user->name }}</p>
            <p>Email: {{ $company->email }}</p>
            <p>Phone: {{ $company->phone }}</p>
            <p>Address: {{ $company->address }}</p>

            <p>
                Status: <strong>{{ ucfirst($company->approval_status) }}</strong>
            </p>

            <form method="POST" action="{{ route('admin.sellers.updateStatus', $company->id) }}">

                @csrf
                @method('PATCH')

                <select name="approval_status">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>

                <button type="submit">Update Status</
            button>

            </form>

        </div>

    @endforeach

</body>

</html>