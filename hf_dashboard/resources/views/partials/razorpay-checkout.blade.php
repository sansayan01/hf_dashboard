{{-- Shared Razorpay checkout helper for dashboard forms.
     Usage: await window.HFPayWithRazorpay({ purpose, subjectId, amount, designation, name, email, phone, description })
     Resolves with { razorpay_order_id, razorpay_payment_id, razorpay_signature } or throws Error with a user-facing message.
     The server order endpoint resolves fixed amounts itself (membership/joining/due);
     the returned signature is verified again on the final form submit. --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    window.HFPayWithRazorpay = async function (opts) {
        opts = opts || {};

        const body = new URLSearchParams();
        body.set('purpose', opts.purpose || '');
        if (opts.subjectId) body.set('subject_id', opts.subjectId);
        if (opts.amount) body.set('amount', opts.amount);
        if (opts.designation) body.set('designation', opts.designation);
        if (opts.name) body.set('name', opts.name);
        if (opts.email) body.set('email', opts.email);
        if (opts.phone) body.set('phone', opts.phone);

        let data = {};
        try {
            const res = await fetch('{{ url("/payments/order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body.toString()
            });
            data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || 'Could not start the payment. Please try again.');
            }
        } catch (err) {
            if (err instanceof Error) throw err;
            throw new Error('Could not start the payment. Please try again.');
        }

        if (typeof Razorpay === 'undefined') {
            throw new Error('Payment gateway could not be loaded. Check your internet connection and try again.');
        }

        return new Promise((resolve, reject) => {
            const rzp = new Razorpay({
                key: data.key_id,
                order_id: data.order_id,
                amount: data.amount,
                currency: data.currency || 'INR',
                name: 'Humanity Foundation',
                description: opts.description || 'Humanity Foundation Payment',
                prefill: {
                    name: opts.name || '',
                    email: opts.email || '',
                    contact: opts.phone || ''
                },
                theme: { color: '#3049E0' },
                handler: function (resp) {
                    resolve({
                        razorpay_order_id: resp.razorpay_order_id,
                        razorpay_payment_id: resp.razorpay_payment_id,
                        razorpay_signature: resp.razorpay_signature
                    });
                },
                modal: {
                    ondismiss: function () {
                        reject(new Error('Payment cancelled.'));
                    }
                }
            });
            rzp.on('payment.failed', function () {
                reject(new Error('Payment failed. Please try again.'));
            });
            rzp.open();
        });
    };
</script>
