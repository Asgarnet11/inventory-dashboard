@extends('layouts.app')

@section('title', 'Sales')

@section('content')

    <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
        <h2 class="text-lg lg:text-xl font-semibold mb-4">All Sales</h2>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full min-w-max">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Event</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Date of Sale</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Quantity</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Price per Ticket</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Total Amount</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Payment Method</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="p-3">
                                <a href="{{ route('purchases.index') }}"
                                    class="text-blue-600 hover:text-blue-800 hover:underline font-medium text-sm">
                                    {{ $sale->purchase->event_name ?? 'N/A' }}
                                </a>
                            </td>
                            <td class="p-3 text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                            <td class="p-3 text-sm text-gray-700">{{ $sale->quantity }}</td>
                            <td class="p-3 text-sm text-gray-700">
                                {{ \Illuminate\Support\Number::currency($sale->price_per_ticket, in: $sale->currency) }}
                            </td>
                            <td class="p-3 text-sm font-semibold text-gray-900">
                                {{ \Illuminate\Support\Number::currency($sale->quantity * $sale->price_per_ticket, in: $sale->currency) }}
                            </td>
                            <td class="p-3 text-sm text-gray-700">{{ $sale->payment_method ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">No sales found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @forelse ($sales as $sale)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="mb-3 pb-3 border-b border-gray-200">
                        <a href="{{ route('purchases.index') }}"
                            class="text-blue-600 hover:text-blue-800 font-semibold block mb-1">
                            {{ $sale->purchase->event_name ?? 'N/A' }}
                        </a>
                        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</p>
                    </div>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Quantity:</span>
                            <span class="font-medium text-gray-900">{{ $sale->quantity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price per Ticket:</span>
                            <span class="font-medium text-gray-900">
                                {{ \Illuminate\Support\Number::currency($sale->price_per_ticket, in: $sale->currency) }}
                            </span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200">
                            <span class="text-gray-600 font-medium">Total Amount:</span>
                            <span class="font-semibold text-gray-900">
                                {{ \Illuminate\Support\Number::currency($sale->quantity * $sale->price_per_ticket, in: $sale->currency) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Method:</span>
                            <span class="font-medium text-gray-900">{{ $sale->payment_method ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p>No sales found.</p>
                </div>
            @endforelse
        </div>
    </div>

@endsection
