<x-header />
<article>
    <div class="payment-con">
        <form method="POST" action="{{ route('payment.update', ['orderId' => $order->id]) }}">
            @csrf

            <div class="payment-con-sec1">
                <h1>Delivery</h1>
                <input class="name" type="text" name="name" placeholder="Name" required>
                <input class="company" type="text" name="company" placeholder="Company (optional)">
                <input class="address" type="text" name="address" placeholder="Address" required>
                <div class="address-sec">
                    <input class="postcode" type="text" name="postcode" pattern="[0-9]{5}" placeholder="Postcode" required>
                    <input class="city" type="text" name="city" placeholder="City" required>
                    <select name="state" required>
                        <option value="" disabled selected hidden>State/territory</option>
                        <option value="Johor">Johor</option>
                        <option value="Kedah">Kedah</option>
                        <option value="Kelatan">Kelatan</option>
                        <option value="Kuala Lumpur">Kuala Lumpur</option>
                        <option value="Labuan">Labuan</option>
                        <option value="Malacca">Malacca</option>
                        <option value="Negeri Sembilan">Negeri Sembilan</option>
                        <option value="Pahang">Pahang</option>
                        <option value="Penang">Penang</option>
                        <option value="Perak">Perak</option>
                        <option value="Perlis">Perlis</option>
                        <option value="Putrajaya">Putrajaya</option>
                        <option value="Sabah">Sabah</option>
                        <option value="Sarawak">Sarawak</option>
                        <option value="Selangor">Selangor</option>
                        <option value="Terengganu">Terengganu</option>
                    </select>
                </div>
                <input type="text" name="phone" pattern="[0-9]{10,11}" placeholder="Phone Number (10-11 digits)" required>
            </div>

            <div class="payment-con-sec2">
                <h1>Payment</h1>
                <input type="text" id="cardNumber" name="cardNumber" placeholder="Credit/Debit Card Number" required>
                <input type="text" id="cardName" name="cardName" placeholder="Card Holder" required>
                <div class="payment-sec">
                    <input type="text" id="expirationDate" name="expirationDate" pattern="(0[1-9]|1[0-2])\/[0-9]{2}" placeholder="MM/YY" required>
                    <input type="text" id="cvv" name="cvv" pattern="[0-9]{3,4}" placeholder="CVV" required>
                </div>
            </div>

            <div style="display: flex; justify-content: center; gap: 50px; margin-top: 20px;">
                <button type="submit" name="pay" class="text-green-600 underline">Pay Now</button>
            </div>
        </form>

        <form method="GET" action="{{ route('purchase') }}" style="display: flex; justify-content: center; margin-top: 20px;">
            <button type="submit" class="text-red-600 underline">Cancel Payment</button>
        </form>
    </div>
</article>
<x-footer />
