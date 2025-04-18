<x-header />
<article id="contact-us-container">
    <div class="contact-text">
        <h1>Get In Touch</h1>
        <h2>Let us know how can we help by completing the form. We typically respond in 1-2 business days. Call us on +60126782608 or email us at hello@kpopmerch.com</h2>
    </div>

    <div class="contact-form">
        <form name="contact-us" action="mailto:hello@enkorekpopstore.com" method="POST" enctype="text/plain">
            <input type="text" placeholder="Name" id="name" name="name" required>
            <input type="email" placeholder="Email" id="email" name="email" required>
            <input type="text" placeholder="Phone Number" pattern='[0-9]{10,11}' id="phone_number" name="phone_number" required>
            <textarea placeholder="Message" id="msg" name="msg" required></textarea>

            <button type="submit" class="submit" name="contact">Submit Now</button>
        </form>
    </div>
</article>
<x-footer />