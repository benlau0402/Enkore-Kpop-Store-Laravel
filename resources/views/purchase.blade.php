<x-header />

<style>
    .tab-button-con {
        display: flex;
        justify-content: space-around;
        margin-bottom: 20px;
    }
    .tab-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .hidden {
        display: none;
    }
</style>

<article>
    <div class="profile-con">
        <div class="cart-con">
            <h1 class="text-2xl font-bold mb-4">Purchase History</h1>

            @if(count($history) > 0)

                {{-- Tab Buttons --}}
                <div class="tab-button-con">
                    <button type="button" class="tab-button active" data-tab="pending">Pending Payment</button>
                    <button type="button" class="tab-button" data-tab="shipment">Waiting for Shipment</button>
                    <button type="button" class="tab-button" data-tab="completed">Completed</button>
                </div>

                {{-- Tab Contents --}}
                {{-- =========================
                     PENDING PAYMENT TAB
                     ========================= --}}
                <div class="tab-content" id="pending">
                    <h2 class="text-xl font-semibold mb-2">Pending Payment</h2>

                    @php
                        $hasPending = false; // Track whether any Pending order is found
                    @endphp

                    @foreach ($history as $order)
                        @if($order['paymentStatus'] === 'Pending')
                            @php
                                $hasPending = true;
                                $total = 0;
                                foreach ($order['items'] as $item) {
                                    $total += $item['price'] * $item['quantity'];
                                }
                            @endphp

                            <!-- Display THIS order's items in its own table -->
                            <x-cart-table :items="$order['items']" :total="$total" :isCart="false" />

                            {{-- Example actions for this order --}}
                            <div class="mb-4">
                                <form action="{{ route('payment', $order['id']) }}" method="GET" class="inline">
                                    @csrf
                                    <button class="text-green-600 underline">Pay Now</button>
                                </form>
                            
                                <form action="{{ route('order.cancel', $order['id']) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="text-red-600 underline">Cancel Order</button>
                                </form>
                            </div>

                            <hr class="my-6" />
                        @endif
                    @endforeach

                    @if(!$hasPending)
                        <p>No orders pending payment.</p>
                    @endif
                </div>

                {{-- =========================
                     WAITING FOR SHIPMENT TAB
                     ========================= --}}
                <div class="tab-content hidden" id="shipment">
                    <h2 class="text-xl font-semibold mb-2">Waiting for Shipment</h2>

                    @php
                        $hasShipment = false;
                    @endphp

                    @foreach ($history as $order)
                        @if($order['paymentStatus'] === 'Paid' && $order['shipmentStatus'] === 'Processing')
                            @php
                                $hasShipment = true;
                                $total = 0;
                                foreach ($order['items'] as $item) {
                                    $total += $item['price'] * $item['quantity'];
                                }
                            @endphp

                            <x-cart-table :items="$order['items']" :total="$total" :isCart="false" />
                            
                            <hr class="my-6" />
                        @endif
                    @endforeach

                    @if(!$hasShipment)
                        <p>No orders waiting for shipment.</p>
                    @endif
                </div>

                {{-- =========================
                     COMPLETED TAB
                     ========================= --}}
                <div class="tab-content hidden" id="completed">
                    <h2 class="text-xl font-semibold mb-2">Completed Orders</h2>

                    @php
                        $hasCompleted = false;
                    @endphp

                    @foreach ($history as $order)
                        {{-- Make sure to match exact strings for paymentStatus/shipmentStatus --}}
                        @if($order['paymentStatus'] === 'paid' && $order['shipmentStatus'] === 'completed')
                            @php
                                $hasCompleted = true;
                                $total = 0;
                                foreach ($order['items'] as $item) {
                                    $total += $item['price'] * $item['quantity'];
                                }
                            @endphp

                            <x-cart-table :items="$order['items']" :total="$total" :isCart="false" />

                            <hr class="my-6" />
                        @endif
                    @endforeach

                    @if(!$hasCompleted)
                        <p>No completed orders yet.</p>
                    @endif
                </div>

            @else
                <h2 class="text-lg">Your purchase history is empty.</h2>
            @endif
        </div>
    </div>
</article>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all tab buttons.
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Hide all tab content panels.
            tabContents.forEach(content => content.classList.add('hidden'));

            // Show the tab content corresponding to the clicked button.
            const targetTab = this.getAttribute('data-tab');
            document.getElementById(targetTab).classList.remove('hidden');
            // Mark the clicked button as active.
            this.classList.add('active');
        });
    });
});
</script>

<x-footer />
