@extends('layouts.app')

@section('header_title', $donation->exists ? 'Edit Donation' : 'Record Donation')

@section('content')
    @php
        $editing = $donation->exists;
        $fieldClass = 'w-full px-3.5 py-2.5 text-sm font-medium text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 rounded-xl outline-none focus:border-rose-500';
        $labelClass = 'block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5';
    @endphp

    <div class="max-w-3xl mx-auto pb-12">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('donations.index') }}"
                class="inline-flex items-center justify-center w-9 h-9 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl text-slate-500 hover:text-rose-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $editing ? 'Edit Donation' : 'Record Donation' }}</h2>
                <p class="text-xs text-slate-400 font-medium">{{ $editing ? 'Update donor or payment details' : 'Add an offline / office donation record' }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900/60 rounded-2xl border border-slate-200 dark:border-white/5 shadow-sm overflow-hidden">
            <form method="POST" action="{{ $editing ? route('donations.update', $donation) : route('donations.store') }}">
                @csrf
                @if($editing) @method('PUT') @endif

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="{{ $labelClass }}">Donor Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $donation->name) }}" required class="{{ $fieldClass }}">
                            @error('name') <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Donation Amount (₹) <span class="text-rose-500">*</span></label>
                            <input type="number" name="amount" value="{{ old('amount', $donation->amount) }}" required min="1" step="0.01" class="{{ $fieldClass }}">
                            @error('amount') <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Email</label>
                            <input type="email" name="email" value="{{ old('email', $donation->email) }}" class="{{ $fieldClass }}">
                            @error('email') <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $donation->phone) }}" class="{{ $fieldClass }}">
                            @error('phone') <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">PAN Number (for 80G)</label>
                            <input type="text" name="pan_number" value="{{ old('pan_number', $donation->pan_number) }}" maxlength="10" class="{{ $fieldClass }}" placeholder="e.g. ABCDE1234F">
                            @error('pan_number') <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Status <span class="text-rose-500">*</span></label>
                            <select name="status" required class="{{ $fieldClass }}">
                                @foreach(\App\Models\Donation::STATUSES as $key => $label)
                                    <option value="{{ $key }}" {{ old('status', $donation->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Source</label>
                            <select name="source" class="{{ $fieldClass }}">
                                @foreach(\App\Models\Donation::SOURCES as $key => $label)
                                    <option value="{{ $key }}" {{ old('source', $donation->source ?? 'offline') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Payment Method</label>
                            <select name="payment_method" class="{{ $fieldClass }}">
                                <option value="">Select method</option>
                                @foreach(\App\Models\Donation::PAYMENT_METHODS as $key => $label)
                                    <option value="{{ $key }}" {{ old('payment_method', $donation->payment_method) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Paid Date</label>
                            <input type="datetime-local" name="paid_at"
                                value="{{ old('paid_at', $donation->paid_at ? $donation->paid_at->format('Y-m-d\TH:i') : '') }}"
                                class="{{ $fieldClass }}">
                            <p class="text-[11px] text-slate-400 mt-1">Fill this when status is Paid. A receipt number is generated automatically.</p>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Receipt Number</label>
                            <input type="text" value="{{ $donation->receipt_number ?? 'Auto-generated on paid' }}" disabled class="{{ $fieldClass }} opacity-70">
                        </div>
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Address</label>
                        <textarea name="address" rows="2" class="{{ $fieldClass }}">{{ old('address', $donation->address) }}</textarea>
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Donor Message</label>
                        <textarea name="message" rows="2" class="{{ $fieldClass }}">{{ old('message', $donation->message) }}</textarea>
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Internal Notes (follow-up remarks)</label>
                        <textarea name="notes" rows="2" class="{{ $fieldClass }}">{{ old('notes', $donation->notes) }}</textarea>
                    </div>
                </div>

                <div class="px-6 sm:px-8 py-4 bg-slate-50 dark:bg-slate-900/40 border-t border-slate-100 dark:border-white/5 flex items-center justify-end gap-3">
                    <a href="{{ route('donations.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                        {{ $editing ? 'Update Donation' : 'Save Donation' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
