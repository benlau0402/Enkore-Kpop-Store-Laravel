<x-header />

<article>
    <div class="profile-con">
        <div class="cart-con">
            <h1 class="text-2xl font-bold mb-4">Purchase History</h1>

            @if(count($history) > 0)

                {{-- Tab Buttons --}}
                <div class="flex space-x-4 mb-4 border-b pb-2">
                    <button class="tab-button text-blue-600 underline" data-tab="pending">Pending Payment</button>
                    <button class="tab-button" data-tab="shipment">Waiting for Shipment</button>
                    <button class="tab-button" data-tab="completed">Completed</button>
                </div>

                {{-- Tab Contents --}}
                <div class="tab-content" id="pending">
                    <h2 class="text-xl font-semibold mb-2">Pending Payment</h2>
                    @php $items = []; $total = 0; @endphp
                    @foreach ($history as $order)
                        @if($order['payment_status'] === 'Pending')
                            @foreach ($order['items'] as $item)
                                @php
                                    $items[] = $item;
                                    $total += $item['price'] * $item['quantity'];
                                @endphp
                            @endforeach

                            {{-- Example actions --}}
                            <div class="mb-2">
                                <form action="{{ route('payment', $order['id']) }}" method="GET" class="inline">
                                    @csrf
                                    <button class="text-green-600 underline">Pay Now</button>
                                </form>
                            
                                <form action="{{ route('order.cancel', $order['id']) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="text-red-600 underline">Cancel Order</button>
                                </form>
                            </div>
                        @endif
                    @endforeach
                    @if(count($items))
                        <x-cart-table :items="$items" :total="$total" :isCart="false" />
                    @else
                        <p>No orders pending payment.</p>
                    @endif
                </div>

                <div class="tab-content hidden" id="shipment">
                    <h2 class="text-xl font-semibold mb-2">Waiting for Shipment</h2>
                    @php $items = []; $total = 0; @endphp
                    @foreach ($history as $order)
                        @if($order['payment_status'] === 'Paid' && $order['shipment_status'] === 'Processing')
                            @foreach ($order['items'] as $item)
                                @php
                                    $items[] = $item;
                                    $total += $item['price'] * $item['quantity'];
                                @endphp
                            @endforeach
                        @endif
                    @endforeach
                    @if(count($items))
                        <x-cart-table :items="$items" :total="$total" :isCart="false" />
                    @else
                        <p>No orders waiting for shipment.</p>
                    @endif
                </div>

                <div class="tab-content hidden" id="completed">
                    <h2 class="text-xl font-semibold mb-2">Completed Orders</h2>
                    @php $items = []; $total = 0; @endphp
                    @foreach ($history as $order)
                        @if($order['payment_status'] === 'paid' && $order['shipment_status'] === 'completed')
                            @foreach ($order['items'] as $item)
                                @php
                                    $items[] = $item;
                                    $total += $item['price'] * $item['quantity'];
                                @endphp
                            @endforeach
                        @endif
                    @endforeach
                    @if(count($items))
                        <x-cart-table :items="$items" :total="$total" :isCart="false" />
                    @else
                        <p>No completed orders yet.</p>
                    @endif
                </div>

            @else
                <h2 class="text-lg">Your purchase history is empty.</h2>
            @endif
        </div>
    </div>
</article>

{{-- Tab JavaScript --}}
<script>
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', () => {
        console.log('all btn been clicked');
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('text-blue-600', 'underline'));
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));

            button.classList.add('text-blue-600', 'underline');
            const tabId = button.getAttribute('data-tab');
            document.getElementById(tabId).classList.remove('hidden');
        });
    });
</script>

<x-footer />
