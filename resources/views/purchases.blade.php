@extends('layouts.app')

@section('title', 'Purchases')

@section('summary-cards')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Tickets Bought
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold text-gray-900">
                {{ $summary->ticketsBought }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Tickets Sold
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold text-blue-600">
                {{ $summary->ticketsSold }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Remaining Tickets
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold text-green-600">
                {{ $summary->ticketsRemaining }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Total Cost
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold text-red-600">
                {{ number_format($summary->totalCost, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Total Revenue
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold text-green-600">
                {{ number_format($summary->totalRevenue, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                Profit
            </h3>
            <p
                class="text-2xl lg:text-3xl font-semibold {{ $summary->totalProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($summary->totalProfit, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xs lg:text-sm font-medium text-gray-500 mb-2">
                ROI
            </h3>
            <p class="text-2xl lg:text-3xl font-semibold {{ $summary->totalRoi >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($summary->totalRoi, 1) }}%
            </p>
        </div>

    </div>
@endsection

@section('content')

    <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200 mb-6 lg:mb-8">
        <h2 class="text-lg lg:text-xl font-semibold mb-4">Purchases</h2>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full min-w-max">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Event</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Event Date</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Tickets (B/S/L)</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Total Cost</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Total Revenue</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Profit</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">ROI %</th>
                        <th class="text-left p-3 font-semibold text-sm text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases as $purchase)
                        <tr class="border-b border-gray-100 hover:bg-gray-50" x-data="{ modalOpen: false }">
                            <td class="p-3 text-sm">{{ $purchase->event_name }}</td>
                            <td class="p-3 text-sm">{{ \Carbon\Carbon::parse($purchase->event_date)->format('d/m/Y') }}
                            </td>
                            <td class="p-3 text-sm">
                                {{ $purchase->quantity }} /
                                <span class="text-green-600 font-medium">{{ $purchase->tickets_sold }}</span> /
                                <span class="text-blue-600 font-medium">{{ $purchase->tickets_remaining }}</span>
                            </td>
                            <td class="p-3 text-sm text-red-600 font-medium">
                                {{ $purchase->formatCurrency($purchase->total_cost) }}</td>
                            <td class="p-3 text-sm text-green-600 font-medium">
                                {{ $purchase->formatCurrency($purchase->total_revenue) }}</td>
                            <td
                                class="p-3 text-sm {{ $purchase->profit >= 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ $purchase->formatCurrency($purchase->profit) }}
                            </td>
                            <td
                                class="p-3 text-sm {{ $purchase->roi >= 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ number_format($purchase->roi, 2) }}%
                            </td>
                            <td class="p-3">
                                <button @click="modalOpen = true"
                                    class="text-sm text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                    View / Add Sales
                                </button>
                            </td>

                            <!-- Modal -->
                            <td class="absolute" colspan="8">
                                <div x-show="modalOpen" @click.away="modalOpen = false" x-transition
                                    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">

                                    <div @click.stop
                                        class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                                        <div
                                            class="p-4 lg:p-6 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white">
                                            <h2 class="text-lg lg:text-xl font-semibold">Sales for:
                                                {{ $purchase->event_name }}</h2>
                                            <button @click="modalOpen = false"
                                                class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
                                        </div>

                                        <div class="p-4 lg:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                                            <div>
                                                <h3 class="text-base lg:text-lg font-medium mb-4">Add New Sale</h3>
                                                <form action="{{ route('sales.storeForPurchase', $purchase) }}"
                                                    method="POST">
                                                    @csrf
                                                    <div class="mb-4">
                                                        <label for="sale_date_{{ $purchase->id }}"
                                                            class="block text-sm font-medium text-gray-700 mb-2">Sale
                                                            Date</label>
                                                        <input type="date" id="sale_date_{{ $purchase->id }}"
                                                            name="sale_date"
                                                            class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                            required>
                                                    </div>
                                                    <div class="mb-4">
                                                        <label for="quantity_{{ $purchase->id }}"
                                                            class="block text-sm font-medium text-gray-700 mb-2">Quantity
                                                            Sold (Remaining: {{ $purchase->tickets_remaining }})</label>
                                                        <input type="number" id="quantity_{{ $purchase->id }}"
                                                            name="quantity"
                                                            class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                            required min="1"
                                                            max="{{ $purchase->tickets_remaining }}">
                                                    </div>
                                                    <div class="mb-4">
                                                        <label for="price_per_ticket_{{ $purchase->id }}"
                                                            class="block text-sm font-medium text-gray-700 mb-2">Price per
                                                            Ticket ({{ $purchase->currency }})</label>
                                                        <input type="text" id="price_per_ticket_{{ $purchase->id }}"
                                                            name="price_per_ticket" placeholder="e.g. 150.00"
                                                            class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                            required>
                                                    </div>
                                                    <div class="mb-4">
                                                        <label for="payment_method_{{ $purchase->id }}"
                                                            class="block text-sm font-medium text-gray-700 mb-2">Payment
                                                            Method</label>
                                                        <input type="text" id="payment_method_{{ $purchase->id }}"
                                                            name="payment_method" placeholder="e.g. PayPal, Stripe"
                                                            class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                    </div>
                                                    <div class="text-right">
                                                        <button type="submit"
                                                            class="w-full lg:w-auto bg-blue-600 text-white font-semibold py-2.5 px-6 rounded-lg hover:bg-blue-700 transition duration-200 shadow-sm">
                                                            Add Sale
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div>
                                                <h3 class="text-base lg:text-lg font-medium mb-4">Existing Sales
                                                    ({{ $purchase->tickets_sold }} sold)</h3>
                                                <div class="space-y-3 max-h-96 overflow-y-auto">
                                                    @forelse ($purchase->sales as $sale)
                                                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                            <p class="font-semibold text-sm">{{ $sale->quantity }}
                                                                ticket(s) at
                                                                {{ $purchase->formatCurrency($sale->price_per_ticket) }}
                                                                each</p>
                                                            <p class="text-xs text-gray-600 mt-1">Date:
                                                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}
                                                                | Method: {{ $sale->payment_method ?? 'N/A' }}</p>
                                                        </div>
                                                    @empty
                                                        <p class="text-gray-500 text-sm">No sales recorded for this
                                                            purchase yet.</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">No purchases found. Add one below!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @forelse ($purchases as $purchase)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
                    x-data="{ modalOpen: false }">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $purchase->event_name }}</h3>
                            <p class="text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($purchase->event_date)->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 mb-3 text-sm">
                        <div class="text-center p-2 bg-gray-50 rounded">
                            <p class="text-xs text-gray-500 mb-1">Bought</p>
                            <p class="font-semibold">{{ $purchase->quantity }}</p>
                        </div>
                        <div class="text-center p-2 bg-green-50 rounded">
                            <p class="text-xs text-gray-500 mb-1">Sold</p>
                            <p class="font-semibold text-green-600">{{ $purchase->tickets_sold }}</p>
                        </div>
                        <div class="text-center p-2 bg-blue-50 rounded">
                            <p class="text-xs text-gray-500 mb-1">Left</p>
                            <p class="font-semibold text-blue-600">{{ $purchase->tickets_remaining }}</p>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm mb-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Cost:</span>
                            <span
                                class="font-semibold text-red-600">{{ $purchase->formatCurrency($purchase->total_cost) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Revenue:</span>
                            <span
                                class="font-semibold text-green-600">{{ $purchase->formatCurrency($purchase->total_revenue) }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-2">
                            <span class="text-gray-600">Profit:</span>
                            <span class="font-semibold {{ $purchase->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $purchase->formatCurrency($purchase->profit) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">ROI:</span>
                            <span class="font-semibold {{ $purchase->roi >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($purchase->roi, 2) }}%
                            </span>
                        </div>
                    </div>

                    <button @click="modalOpen = true"
                        class="w-full bg-blue-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                        View / Add Sales
                    </button>

                    <!-- Modal (same as desktop) -->
                    <div x-show="modalOpen" @click.away="modalOpen = false" x-transition
                        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">

                        <div @click.stop
                            class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                            <div
                                class="p-4 lg:p-6 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white">
                                <h2 class="text-lg lg:text-xl font-semibold">Sales for: {{ $purchase->event_name }}</h2>
                                <button @click="modalOpen = false"
                                    class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
                            </div>

                            <div class="p-4 lg:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="text-base lg:text-lg font-medium mb-4">Add New Sale</h3>
                                    <form action="{{ route('sales.storeForPurchase', $purchase) }}" method="POST">
                                        @csrf
                                        <div class="mb-4">
                                            <label for="sale_date_mobile_{{ $purchase->id }}"
                                                class="block text-sm font-medium text-gray-700 mb-2">Sale Date</label>
                                            <input type="date" id="sale_date_mobile_{{ $purchase->id }}"
                                                name="sale_date"
                                                class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                required>
                                        </div>
                                        <div class="mb-4">
                                            <label for="quantity_mobile_{{ $purchase->id }}"
                                                class="block text-sm font-medium text-gray-700 mb-2">Quantity Sold
                                                (Remaining: {{ $purchase->tickets_remaining }})</label>
                                            <input type="number" id="quantity_mobile_{{ $purchase->id }}"
                                                name="quantity"
                                                class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                required min="1" max="{{ $purchase->tickets_remaining }}">
                                        </div>
                                        <div class="mb-4">
                                            <label for="price_per_ticket_mobile_{{ $purchase->id }}"
                                                class="block text-sm font-medium text-gray-700 mb-2">Price per Ticket
                                                ({{ $purchase->currency }})</label>
                                            <input type="text" id="price_per_ticket_mobile_{{ $purchase->id }}"
                                                name="price_per_ticket" placeholder="e.g. 150.00"
                                                class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                required>
                                        </div>
                                        <div class="mb-4">
                                            <label for="payment_method_mobile_{{ $purchase->id }}"
                                                class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                                            <input type="text" id="payment_method_mobile_{{ $purchase->id }}"
                                                name="payment_method" placeholder="e.g. PayPal, Stripe"
                                                class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        <div class="text-right">
                                            <button type="submit"
                                                class="w-full lg:w-auto bg-blue-600 text-white font-semibold py-2.5 px-6 rounded-lg hover:bg-blue-700 transition duration-200 shadow-sm">
                                                Add Sale
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div>
                                    <h3 class="text-base lg:text-lg font-medium mb-4">Existing Sales
                                        ({{ $purchase->tickets_sold }} sold)</h3>
                                    <div class="space-y-3 max-h-96 overflow-y-auto">
                                        @forelse ($purchase->sales as $sale)
                                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <p class="font-semibold text-sm">{{ $sale->quantity }} ticket(s) at
                                                    {{ $purchase->formatCurrency($sale->price_per_ticket) }} each</p>
                                                <p class="text-xs text-gray-600 mt-1">Date:
                                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }} |
                                                    Method: {{ $sale->payment_method ?? 'N/A' }}</p>
                                            </div>
                                        @empty
                                            <p class="text-gray-500 text-sm">No sales recorded for this purchase yet.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p>No purchases found. Add one below!</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-4 lg:p-6 rounded-lg shadow-sm border border-gray-200">
        <h2 class="text-lg lg:text-xl font-semibold mb-4">Manually add a purchase</h2>

        <form action="{{ route('purchases.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">

                <div>
                    <label for="event_name" class="block text-sm font-medium text-gray-700 mb-2">Event Name</label>
                    <input type="text" id="event_name" name="event_name"
                        class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('event_name') }}" required>
                    @error('event_name')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Event Date</label>
                    <input type="date" id="event_date" name="event_date"
                        class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('event_date') }}" required>
                    @error('event_date')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity (Tickets
                        Bought)</label>
                    <input type="number" id="quantity" name="quantity"
                        class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('quantity') }}" required min="1">
                    @error('quantity')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="cost_per_ticket" class="block text-sm font-medium text-gray-700 mb-2">Cost per
                        Ticket</label>
                    <input type="text" id="cost_per_ticket" name="cost_per_ticket" placeholder="e.g. 50.99"
                        class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('cost_per_ticket') }}" required>
                    @error('cost_per_ticket')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                    <select id="currency" name="currency"
                        class="w-full p-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="GBP" @if (old('currency') == 'GBP') selected @endif>GBP (£)</option>
                        <option value="USD" @if (old('currency') == 'USD') selected @endif>USD ($)</option>
                        <option value="EUR" @if (old('currency') == 'EUR') selected @endif>EUR (€)</option>
                    </select>
                    @error('currency')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-6 text-right">
                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 text-white font-semibold py-2.5 px-8 rounded-lg hover:bg-blue-700 transition duration-200 shadow-sm">
                    Add Purchase
                </button>
            </div>
        </form>
    </div>

@endsection
