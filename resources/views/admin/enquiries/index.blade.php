<!DOCTYPE html>
<html>

<head>
    <title>Manage Enquiries</title>
</head>

<body>

    <h1>All Buyer Enquiries</h1>

    @forelse($enquiries as $enquiry)

                <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px;">

                    <h3>{{ $enquiry->product->name }}</h3>

                    <p><strong>Buyer:</strong> {{ $enquiry->buyer->name }}</p>

                    <p><strong>Seller:</strong>
                        {{ $enquiry->product->company->company_name }}
                    </p>

                    <p><strong>Quantity:</strong>
                        {{ $enquiry->quantity }} {{ $enquiry->unit }}
                    </p>

                    <p><strong>Message:</strong> {{ $enquiry->message }}</p>

                    <p><strong>Status:</strong> {{ ucfirst($enquiry->status) }}</p>
        <form method="POST" action="{{ route('admin.enquiries.updateStatus', $enquiry->id) }}">
            @csrf
            @method('PATCH')

            <label>Update Status:</label>

            <select name="status">
                <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New</option>
                <option value="viewed" {{ $enquiry->status === 'viewed' ? 'selected' : '' }}>Viewed</option>
                <option value="responded" {{ $enquiry->status === 'responded' ? 'selected' : '' }}>Responded</option>
                <option value="closed" {{ $enquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <button type="submit">Update Status</button>
        </form>
                    <h4>Seller Responses</h4>

                    @forelse($enquiry->responses as $response)
                        <p>{{ $response->seller->name }}: {{ $response->response }}</p>
                    @empty
                        <p>No seller response yet.</p>
                    @endforelse

                </div>

    @empty

        <p>No enquiries found.</p>

    @endforelse

    {{ $enquiries->links() }}

</body>

</html>
