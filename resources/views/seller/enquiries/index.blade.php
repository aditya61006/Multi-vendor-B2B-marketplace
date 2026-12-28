<!DOCTYPE html>
<html>

<head>
    <title>Incoming Enquiries</title>
</head>

<body>

    <h1>Incoming Product Enquiries</h1>

    @forelse($enquiries as $enquiry)

        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px;">

            <h3>{{ $enquiry->product->name }}</h3>

            <p><strong>Buyer:</strong> {{ $enquiry->buyer->name }}</p>

            <p><strong>Quantity:</strong>
                {{ $enquiry->quantity }} {{ $enquiry->unit }}
            </p>

            <p><strong>Message:</strong> {{ $enquiry->message }}</p>

            <p><strong>Email:</strong> {{ $enquiry->contact_email }}</p>

            <p><strong>Phone:</strong> {{ $enquiry->contact_phone }}</p>

            <p><strong>Status:</strong> {{ ucfirst($enquiry->status) }}</p>
            <h4>Respond to Buyer</h4>

            <form method="POST" action="{{ route('seller.enquiries.respond', $enquiry->id) }}">
                @csrf

                <textarea name="response" placeholder="Write your response..." required></textarea>

                <button type="submit">Send Response</button>
            </form>
            <h4>Previous Responses</h4>

            @foreach($enquiry->responses as $response)
                <div style="background:#f2f2f2; padding:10px; margin:5px;">
                    <p>{{ $response->response }}</p>
                    <small>{{ $response->created_at->format('d M Y, h:i A') }}</small>
                </div>
            @endforeach

        </div>

    @empty

        <p>No enquiries received yet.</p>

    @endforelse

    {{ $enquiries->links() }}

</body>

</html>