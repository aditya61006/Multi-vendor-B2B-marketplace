<!DOCTYPE html>
<html>

<head>
    <title>My Enquiries</title>
</head>

<body>

    <h1>My Enquiry History</h1>

    @forelse($enquiries as $enquiry)

        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px;">

            <h3>{{ $enquiry->product->name }}</h3>

            <p><strong>Seller:</strong>
                {{ $enquiry->product->company->company_name }}
            </p>

            <p><strong>Quantity:</strong>
                {{ $enquiry->quantity }} {{ $enquiry->unit }}
            </p>

            <p><strong>Your Message:</strong> {{ $enquiry->message }}</p>

            <p><strong>Status:</strong> {{ ucfirst($enquiry->status) }}</p>

            <h4>Seller Responses</h4>

            @forelse($enquiry->responses as $response)

                <div style="background:#f2f2f2; padding:10px; margin:5px;">
                    <p>{{ $response->response }}</p>
                    <small>
                        Replied by {{ $response->seller->name }}
                        on {{ $response->created_at->format('d M Y') }}
                    </small>
                </div>

            @empty
                <p>No response from seller yet.</p>
            @endforelse

        </div>

    @empty

        <p>You have not sent any enquiries yet.</p>

    @endforelse

    {{ $enquiries->links() }}

</body>

</html>