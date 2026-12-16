@extends('layouts.app')

@section('title', 'Membership Registration')
@section('header_title', 'Upgrade to Premium Membership')

@section('content')
    <div class="max-w-4xl mx-auto pb-20">
        <!-- Patient Info Card (Read Only) -->
        <div
            class="glass bg-white dark:bg-darkbg/40 rounded-3xl border border-slate-200/10 dark:border-white/5 shadow-xl overflow-hidden mb-8">
            <div
                class="p-8 border-b border-slate-100 dark:border-white/5 bg-slate-50/50 dark:bg-white/5 flex items-center justify-between">
                <div>
                    <h3 class="font-black text-xl text-slate-800 dark:text-white">Patient Profile</h3>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Verify details before upgrading to membership.</p>
                </div>
                <div
                    class="px-4 py-2 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-xl text-xs font-black uppercase tracking-widest">
                    ID: {{ $patient->patient_id }}
                </div>
            </div>
            <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Full Name</p>
                    <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $patient->full_name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Phone</p>
                    <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $patient->phone_number }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Age / Gender</p>
                    <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $patient->age }} Yrs /
                        {{ ucfirst($patient->gender) }}
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-darkbg/40 rounded-3xl border border-slate-200/10 dark:border-white/5 shadow-xl overflow-hidden">
            <div class="p-8 border-b border-slate-100 dark:border-white/5 bg-amber-500/5">
                <h3 class="font-black text-xl text-slate-800 dark:text-white flex items-center">
                    <svg class="w-6 h-6 text-amber-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Membership Registration Form
                </h3>
                <p class="text-sm text-slate-500 mt-1 font-medium italic">Complete the following details to register this
                    patient as a premium member.</p>
            </div>

            <form action="{{ route('patients.membership.register', $patient->id) }}" method="POST"
                enctype="multipart/form-data" class="p-8 space-y-8">
                @csrf

                <!-- Section: Personal Info (Updates existing if changed) -->
                <div class="space-y-6">
                    <div
                        class="flex items-center space-x-4 p-4 bg-slate-50 dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/5">
                        <div class="h-6 w-1.5 bg-amber-500 rounded-full shadow-[0_0_12px_rgba(245,158,11,0.5)]"></div>
                        <h4
                            class="font-black text-lg uppercase tracking-[0.2em] text-slate-800 dark:text-white underline underline-offset-[12px] decoration-amber-500/40 decoration-4">
                            verification & updates</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Confirm Full
                                Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $patient->full_name) }}" required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white"
                                oninput="this.value = this.value.split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Confirm
                                Phone</label>
                            <input type="tel" name="phone_number" value="{{ old('phone_number', $patient->phone_number) }}"
                                required maxlength="10"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Age</label>
                            <input type="number" name="age" value="{{ old('age', $patient->age) }}" required min="1"
                                max="120"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Gender</label>
                            <select name="gender" required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none">
                                <option value="male" {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>Male
                                </option>
                                <option value="female" {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>
                                    Female</option>
                                <option value="other" {{ old('gender', $patient->gender) == 'other' ? 'selected' : '' }}>Other
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section: Membership Purpose -->
                <div class="space-y-8 pt-16 mt-8 border-t border-slate-100 dark:border-white/5">
                    <div
                        class="flex items-center space-x-4 p-4 bg-slate-50 dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/5">
                        <div class="h-6 w-1.5 bg-indigo-500 rounded-full shadow-[0_0_12px_rgba(99,102,241,0.4)]"></div>
                        <h4
                            class="font-black text-lg uppercase tracking-[0.2em] text-slate-800 dark:text-white underline underline-offset-[12px] decoration-indigo-500/40 decoration-4">
                            premium details</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Father/Husband
                                Name <span class="text-danger">*</span></label>
                            <input type="text" name="relative_name"
                                value="{{ old('relative_name', $patient->relative_name) }}" required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white"
                                placeholder="Relative's Name"
                                oninput="this.value = this.value.split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Blood
                                Group</label>
                            <select name="blood_group"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none">
                                <option value="">Select Blood Group</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                    <option value="{{ $bg }}" {{ old('blood_group', $patient->blood_group) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Aadhar
                                Number <span class="text-danger">*</span></label>
                            <input type="text" name="aadhar_number"
                                value="{{ old('aadhar_number', $patient->aadhar_number) }}" maxlength="12" required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white"
                                placeholder="12-digit Aadhar"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 12)">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">PAN
                                Number</label>
                            <input type="text" name="pan_number" value="{{ old('pan_number', $patient->pan_number) }}"
                                maxlength="10"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white uppercase"
                                placeholder="ABCDE1234F" oninput="validatePAN(this)">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">District <span
                                    class="text-danger">*</span></label>
                            <select id="district-select" name="district" required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none">
                                <option value="">Select District</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Block <span
                                    class="text-danger">*</span></label>
                            <select id="block-select" name="block" disabled required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none disabled:opacity-50">
                                <option value="">Select Block</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">GP <span
                                    class="text-danger">*</span></label>
                            <select id="gp-select" name="gp" disabled required
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none disabled:opacity-50">
                                <option value="">Select GP</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Full
                            Address</label>
                        <textarea name="address" rows="3" required
                            class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white resize-none"
                            oninput="this.value = this.value.split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')">{{ old('address', $patient->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">PIN
                                Code <span class="text-danger">*</span></label>
                            <input type="text" name="pin" value="{{ old('pin', $patient->pin) }}" required maxlength="6"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest">Insurance
                                Requirement</label>
                            <select name="insurance_loan_req"
                                class="w-full px-5 py-4 bg-slate-100/50 dark:bg-slate-800 border-2 border-transparent focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 rounded-2xl transition-all outline-none text-sm font-bold text-slate-700 dark:text-white appearance-none">
                                <option value="No" {{ old('insurance_loan_req', $patient->insurance_loan_req) == 'No' ? 'selected' : '' }}>No</option>
                                <option value="Yes" {{ old('insurance_loan_req', $patient->insurance_loan_req) == 'Yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- Section: Payment Details (Matching User Registration Design) -->
                <div class="space-y-8 pt-16 mt-8 border-t border-slate-100 dark:border-white/5">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-1.5 h-6 bg-accent rounded-full shadow-[0_0_12px_rgba(60,80,224,0.4)]"></div>
                        <h4 class="font-bold text-slate-800 dark:text-white uppercase tracking-wider text-xs">Joining
                            Donation & Payment</h4>
                    </div>

                    <!-- Required Donation Card -->
                    <div
                        class="bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-[2rem] p-10 mb-6 text-center">
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Required Joining
                            Donation</p>
                        <h3 class="text-6xl font-black text-slate-800 dark:text-white">₹<span
                                id="donation-amount-display">200</span></h3>
                        <p class="text-xs text-slate-400 mt-4 italic">* This is a one-time joining donation for
                            premium membership.</p>

                        <!-- Hidden Logic Inputs -->
                        <input type="hidden" name="membership_fee" value="200">
                        <input type="hidden" name="discount_percentage" id="discount_percentage" value="0">
                        <input type="hidden" name="discount_amount" id="discount_amount_input" value="0">
                        <input type="hidden" name="final_amount" id="final_amount_input" value="200">
                        <input type="hidden" name="amount_paid" id="amount_paid" value="200">
                        <input type="hidden" name="due_amount" id="due_amount_input" value="0">
                    </div>

                    <!-- Payment Mode Selection -->
                    <div
                        class="mb-8 p-6 bg-slate-50 dark:bg-white/5 rounded-2xl border border-slate-200 dark:border-white/5">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Payment
                            Mode</label>
                        <div class="relative">
                            <select id="payment-mode-select"
                                class="w-full h-12 pl-4 pr-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold focus:ring-2 focus:ring-accent/50 outline-none transition appearance-none">
                                <option value="" disabled>Choose Payment Mode...</option>
                                <option value="razorpay" selected>💳 Pay Online via Razorpay (UPI / Card / Netbanking)</option>
                                <option value="coupon">🎟️ Redeem Coupon Code</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                                        <!-- Razorpay Payment Card -->
                    <div id="razorpay-payment-section"
                        class="bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-[2rem] p-8 mb-8">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div>
                                <h5 class="font-black text-slate-800 dark:text-white text-sm uppercase tracking-wider">Pay Online via Razorpay</h5>
                                <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-bold">UPI, Cards & Netbanking — secure payment</p>
                                <p id="razorpay-paid-msg" class="hidden mt-3 text-sm font-bold text-emerald-600 dark:text-emerald-400"></p>
                            </div>
                            <button type="button" id="razorpay-pay-btn"
                                class="inline-flex items-center px-10 py-5 bg-accent text-white font-black rounded-2xl shadow-xl shadow-accent/25 hover:shadow-accent/40 hover:-translate-y-1 transition-all">
                                Pay ₹200 via Razorpay
                            </button>
                        </div>
                        <input type="hidden" name="razorpay_order_id" id="rzp_order_id" value="">
                        <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id" value="">
                        <input type="hidden" name="razorpay_signature" id="rzp_signature" value="">
                    </div>

                    <!-- Coupon Code Input Box (Hidden) -->
                    <div id="coupon-code-section" class="hidden relative group/coupon mb-8 max-w-2xl mx-auto">
                        <div
                            class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl p-8 shadow-2xl">
                            <div class="flex items-center justify-between mb-6">
                                <h4 class="font-black text-slate-800 dark:text-white text-sm uppercase tracking-wider">
                                    Redeem Coupon Code</h4>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <input type="text" id="coupon_code_input" name="coupon_code" placeholder="HF-MEMB-XXXXX"
                                    class="flex-1 px-5 py-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/5 rounded-2xl focus:border-accent transition-all outline-none font-mono text-lg font-bold tracking-widest uppercase dark:text-white">
                                <button type="button" onclick="validateCoupon()" id="apply-coupon-btn"
                                    class="px-8 py-4 bg-accent hover:bg-accent/90 text-white font-black rounded-2xl shadow-lg transition-all active:scale-95">
                                    Apply Code
                                </button>
                            </div>

                            <div id="coupon-success-message"
                                class="hidden mt-6 p-4 bg-emerald-50 dark:bg-emerald-500/5 border border-emerald-200 dark:border-emerald-500/20 rounded-2xl">
                                <p class="text-emerald-700 dark:text-emerald-400 text-sm font-bold"
                                    id="coupon-success-text"></p>
                            </div>

                            <div id="coupon-error-message"
                                class="hidden mt-6 p-4 bg-rose-50 dark:bg-rose-500/5 border border-rose-200 dark:border-rose-500/20 rounded-2xl">
                                <p class="text-rose-700 dark:text-rose-400 text-sm font-bold" id="coupon-error-text"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Payment Method Input (Controlled by JS) -->
                    <input type="hidden" name="payment_method" id="payment_method_input" value="">

                    
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-8 border-t border-slate-100 dark:border-white/5">
                    <a href="{{ route('patients.show', $patient->id) }}"
                        class="px-8 py-4 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-slate-200 transition-all">
                        Discard
                    </a>
                    <button type="submit" id="submit-membership-btn"
                        class="hidden px-8 py-4 bg-amber-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl shadow-lg shadow-amber-500/20 hover:scale-110 active:scale-95 transition-all flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Confirm & Upgrade to Membership
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/locations.js') }}"></script>
    @include('partials.razorpay-checkout')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const districtSelect = document.getElementById('district-select');
            const blockSelect = document.getElementById('block-select');
            const gpSelect = document.getElementById('gp-select');

            // Values from model
            const savedDistrict = "{{ $patient->district }}";
            const savedBlock = "{{ $patient->block }}";
            const savedGP = "{{ $patient->gp }}";

            // Populate Districts
            if (window.locationData && window.locationData["West Bengal"]) {
                const wbDistricts = Object.keys(window.locationData["West Bengal"]).sort();
                wbDistricts.forEach(dist => {
                    const option = new Option(dist, dist);
                    if (dist === savedDistrict) option.selected = true;
                    districtSelect.add(option);
                });
                if (savedDistrict) districtSelect.dispatchEvent(new Event('change'));
            }

            districtSelect.addEventListener('change', function () {
                const district = this.value;
                blockSelect.innerHTML = '<option value="">Select Block</option>';
                gpSelect.innerHTML = '<option value="">Select GP</option>';
                gpSelect.disabled = true;

                if (district && window.locationData["West Bengal"][district]) {
                    blockSelect.disabled = false;
                    const blocks = Object.keys(window.locationData["West Bengal"][district]).sort();
                    blocks.forEach(block => {
                        const option = new Option(block, block);
                        if (block === savedBlock) option.selected = true;
                        blockSelect.add(option);
                    });
                    if (savedBlock) blockSelect.dispatchEvent(new Event('change'));
                } else {
                    blockSelect.disabled = true;
                }
            });

            blockSelect.addEventListener('change', function () {
                const district = districtSelect.value;
                const block = this.value;
                gpSelect.innerHTML = '<option value="">Select GP</option>';

                if (district && block && window.locationData["West Bengal"][district][block]) {
                    gpSelect.disabled = false;
                    const gps = window.locationData["West Bengal"][district][block].sort();
                    gps.forEach(gp => {
                        const option = new Option(gp, gp);
                        if (gp === savedGP) option.selected = true;
                        gpSelect.add(option);
                    });
                } else {
                    gpSelect.disabled = true;
                }
            });

            // Payment Mode Logic (Razorpay + Coupon)
            const modeSelect = document.getElementById('payment-mode-select');
            const razorpaySection = document.getElementById('razorpay-payment-section');
            const couponSection = document.getElementById('coupon-code-section');
            const methodInput = document.getElementById('payment_method_input');
            const submitBtn = document.getElementById('submit-membership-btn');
            const couponInput = document.getElementById('coupon_code_input');
            const couponBtn = document.getElementById('apply-coupon-btn');
            const couponSuccessMsg = document.getElementById('coupon-success-message');
            const couponErrorMsg = document.getElementById('coupon-error-message');
            const donationDisplay = document.getElementById('donation-amount-display');
            const feeInput = document.querySelector('input[name="membership_fee"]');
            const razorpayPayBtn = document.getElementById('razorpay-pay-btn');
            const razorpayPaidMsg = document.getElementById('razorpay-paid-msg');
            let razorpayPaid = false;
            let couponApplied = false;

            function resetCouponUI() {
                couponInput.value = '';
                couponInput.readOnly = false;
                couponBtn.innerHTML = 'Apply Code';
                couponBtn.disabled = false;
                couponBtn.classList.remove('bg-emerald-500');
                couponBtn.classList.add('bg-accent');
                couponSuccessMsg.classList.add('hidden');
                couponErrorMsg.classList.add('hidden');
                couponApplied = false;
            }

            function refreshSubmitState() {
                const mode = modeSelect.value;
                if (mode === 'coupon' && couponApplied) { submitBtn.classList.remove('hidden'); return; }
                if (mode === 'razorpay' && razorpayPaid) { submitBtn.classList.remove('hidden'); return; }
                submitBtn.classList.add('hidden');
            }

            function toggleSections(mode) {
                razorpaySection.classList.toggle('hidden', mode !== 'razorpay');
                couponSection.classList.toggle('hidden', mode !== 'coupon');
                if (mode === 'coupon') {
                    resetCouponUI();
                    methodInput.value = '';
                } else if (mode === 'razorpay') {
                    methodInput.value = razorpayPaid ? 'Razorpay' : '';
                }
                refreshSubmitState();
            }

            if (modeSelect.value) {
                toggleSections(modeSelect.value);
            }

            modeSelect.addEventListener('change', function () {
                toggleSections(this.value);
            });

            razorpayPayBtn.addEventListener('click', async function () {
                const originalText = razorpayPayBtn.innerHTML;
                razorpayPayBtn.disabled = true;
                razorpayPayBtn.innerHTML = 'Processing...';
                try {
                    const result = await window.HFPayWithRazorpay({
                        purpose: 'membership',
                        subjectId: {{ $patient->id }},
                        amount: 200,
                        name: '{{ addslashes($patient->full_name) }}',
                        phone: '{{ $patient->phone_number }}',
                        description: 'Premium Membership - Humanity Foundation'
                    });
                    document.getElementById('rzp_order_id').value = result.razorpay_order_id;
                    document.getElementById('rzp_payment_id').value = result.razorpay_payment_id;
                    document.getElementById('rzp_signature').value = result.razorpay_signature;
                    razorpayPaid = true;
                    methodInput.value = 'Razorpay';
                    razorpayPaidMsg.textContent = 'Payment received ✓ (' + result.razorpay_payment_id + '). You can now submit the form.';
                    razorpayPaidMsg.classList.remove('hidden');
                    razorpayPayBtn.innerHTML = 'Paid ✓';
                } catch (err) {
                    razorpayPayBtn.disabled = false;
                    razorpayPayBtn.innerHTML = originalText;
                    Swal.fire({ icon: 'error', title: 'Payment', text: err.message || 'Payment could not be completed.', ...getSwalConfig() });
                }
                refreshSubmitState();
            });

            window.validateCoupon = async function () {
                const code = couponInput.value.trim();
                const successText = document.getElementById('coupon-success-text');
                const errorText = document.getElementById('coupon-error-text');

                if (!code) {
                    errorText.textContent = 'Please enter a code.';
                    couponErrorMsg.classList.remove('hidden');
                    return;
                }

                couponBtn.disabled = true;
                couponBtn.textContent = 'Verifying...';
                if (typeof showGlobalLoader === 'function') showGlobalLoader();
                couponSuccessMsg.classList.add('hidden');
                couponErrorMsg.classList.add('hidden');

                try {
                    const response = await fetch('{{ route("coupons.validate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ code: code, designation: 'membership' })
                    });

                    const data = await response.json();
                    if (data.valid) {
                        couponApplied = true;
                        successText.textContent = data.message || 'Coupon Applied Successfully!';
                        couponSuccessMsg.classList.remove('hidden');
                        razorpaySection.classList.add('hidden');
                        feeInput.value = 0;
                        donationDisplay.textContent = '0 (Coupon Applied)';
                        document.getElementById('discount_percentage').value = 0;
                        document.getElementById('discount_amount_input').value = 0;
                        document.getElementById('final_amount_input').value = 0;
                        document.getElementById('amount_paid').value = 0;
                        document.getElementById('due_amount_input').value = 0;
                        methodInput.value = 'Coupon';
                        couponBtn.innerHTML = 'Applied ✓';
                        couponBtn.classList.replace('bg-accent', 'bg-emerald-500');
                        couponInput.readOnly = true;
                        submitBtn.classList.remove('hidden');
                    } else {
                        errorText.textContent = data.message || 'Invalid or expired coupon.';
                        couponErrorMsg.classList.remove('hidden');
                        couponBtn.disabled = false;
                        couponBtn.textContent = 'Apply Code';
                    }
                } catch (err) {
                    console.error(err);
                    errorText.textContent = 'Server error. Try again.';
                    couponErrorMsg.classList.remove('hidden');
                    couponBtn.disabled = false;
                    couponBtn.textContent = 'Apply Code';
                } finally {
                    if (typeof hideGlobalLoader === 'function') hideGlobalLoader();
                }
            };

            // Form Validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                if (!methodInput.value) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Payment Required',
                        text: 'Please complete the Razorpay payment or apply a coupon code first.',
                        ...getSwalConfig()
                    });
                    return false;
                }
            });

            // Payment Calculations (kept for compatibility with discount logic)
            window.calculateFinalAmount = function () {
                const baseFee = parseFloat(feeInput.value) || 0;
                const discPercInput = document.getElementById('discount_percentage');
                const discPerc = discPercInput ? (parseFloat(discPercInput.value) || 0) : 0;
                const discAmt = (baseFee * discPerc) / 100;
                const finalAmt = baseFee - discAmt;

                const discAmtInput = document.getElementById('discount_amount_input');
                if (discAmtInput) discAmtInput.value = discAmt.toFixed(2);

                const finalAmtInput = document.getElementById('final_amount_input');
                if (finalAmtInput) finalAmtInput.value = finalAmt.toFixed(2);

                if (!couponApplied) {
                    const amountPaidInput = document.getElementById('amount_paid');
                    if (amountPaidInput) amountPaidInput.value = finalAmt.toFixed(2);
                }

                const dueInput = document.getElementById('due_amount_input');
                if (dueInput) dueInput.value = '0.00';

                if (razorpayPayBtn && !razorpayPaid && finalAmt > 0) {
                    razorpayPayBtn.innerHTML = 'Pay ₹' + finalAmt.toFixed(0) + ' via Razorpay';
                }
            };

            window.calculateDueAmount = function () {
                const dueInput = document.getElementById('due_amount_input');
                if (dueInput) dueInput.value = '0.00';
            };

        });



        window.validatePAN = function (input) {
            let val = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            let result = '';
            for (let i = 0; i < val.length && i < 10; i++) {
                if (i < 5) { if (/[A-Z]/.test(val[i])) result += val[i]; }
                else if (i < 9) { if (/[0-9]/.test(val[i])) result += val[i]; }
                else { if (/[A-Z]/.test(val[i])) result += val[i]; }
            }
            input.value = result;
        };

        // Real-time Uniqueness Check for Aadhaar
        const aadharInput = document.querySelector('input[name="aadhar_number"]');
        if (aadharInput) {
            aadharInput.addEventListener('input', function () {
                const val = this.value;
                if (val.length === 12) {
                    checkPatientUniqueness('aadhar_number', val);
                }
            });
        }

        // Real-time Uniqueness Check for Phone
        const phoneInput = document.querySelector('input[name="phone_number"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                const val = this.value;
                if (val.length === 10) {
                    checkPatientUniqueness('phone_number', val);
                }
            });
        }

        async function checkPatientUniqueness(field, value) {
            try {
                const response = await fetch('{{ route("patients.check-uniqueness") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        field: field,
                        value: value,
                        exclude_id: '{{ $patient->id }}'
                    })
                });

                const data = await response.json();
                if (data.exists) {
                    const p = data.patient;
                    Swal.fire({
                        icon: 'info',
                        title: 'Patient Already Exists!',
                        html: `
                                <div class="text-left p-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-white/5 mt-4">
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Existing Patient Details</p>
                                    <div class="space-y-2">
                                        <p class="text-sm font-bold text-slate-700 dark:text-white">Name: <span class="text-accent">${p.full_name}</span></p>
                                        <p class="text-sm font-bold text-slate-700 dark:text-white">ID: <span class="text-accent">${p.patient_id}</span></p>
                                        <p class="text-sm font-bold text-slate-700 dark:text-white">Phone: <span class="text-accent">${p.phone_number}</span></p>
                                        <p class="text-sm font-bold text-slate-700 dark:text-white">Role: <span class="px-2 py-0.5 rounded text-[10px] ${p.is_member ? 'bg-amber-500/10 text-amber-500' : 'bg-blue-500/10 text-blue-500'} font-black uppercase">${p.is_member ? 'Premium Member' : 'Regular Patient'}</span></p>
                                    </div>
                                    <div class="mt-6">
                                        <a href="/patients/${p.id}" class="inline-block w-full text-center px-4 py-3 bg-accent text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all hover:scale-105">View Profile</a>
                                    </div>
                                </div>
                            `,
                        confirmButtonText: 'Got It',
                        background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                        color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#1e293b',
                        confirmButtonColor: '#3C50E0',
                        customClass: {
                            popup: 'rounded-3xl border border-white/10 shadow-2xl overflow-hidden'
                        }
                    });
                }
            } catch (err) {
                console.error('Uniqueness check failed:', err);
            }
        }
    </script>
@endsection