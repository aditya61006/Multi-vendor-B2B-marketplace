@extends('layouts.app')

@section('title', 'My Enquiries')

@section('content')


    <div class="container enquiry-page">

        <div class="enquiry-heading">
            <h1>My Enquiries</h1>
            <p>Track your product enquiries and seller responses.</p>
        </div>

        @forelse($enquiries as $enquiry)

            <div class="enquiry-card">

                <div class="enquiry-card-header">
                    <h2>{{ $enquiry->product->name }}</h2>

                    <span class="status-badge status-{{ $enquiry->status }}">
                        {{ ucfirst($enquiry->status) }}
                    </span>
                </div>

                <div class="enquiry-details">

                    <p>
                        <strong>Seller:</strong>
                        {{ $enquiry->product->company->company_name }}
                    </p>

                    <p>
                        <strong>Quantity:</strong>
                        {{ $enquiry->quantity }} {{ $enquiry->unit }}
                    </p>

                    <p>
                        <strong>Your Message:</strong>
                        {{ $enquiry->message }}
                    </p>

                    <p>
                        <strong>Enquiry Date:</strong>
                        {{ $enquiry->created_at->format('d M Y') }}
                    </p>

                </div>

                <div class="seller-responses">

                    <h3>Seller Responses</h3>

                    @forelse($enquiry->responses as $response)

                        <div class="response-card">

                            <p>{{ $response->response }}</p>

                            <small>
                                Replied by {{ $response->seller->name }}
                                on {{ $response->created_at->format('d M Y') }}
                            </small>

                        </div>

                    @empty

                        <p class="no-response">
                            No response from seller yet.
                        </p>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="empty-enquiries">
                <h3>No enquiries yet</h3>
                <p>You haven't sent any product enquiries.</p>

                <a href="{{ route('buyer.products.index') }}" class="primary-btn">
                    Browse Products
                </a>
            </div>

        @endforelse

        <div class="pagination-wrapper">
            {{ $enquiries->links() }}
        </div>

    </div>

@endsection