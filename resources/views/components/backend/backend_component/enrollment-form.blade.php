@props(['isEdit' => false, 'enrollment' => null])

<x-form.form
    :route="$isEdit ? route('enrollments.update', $enrollment) : route('enrollments.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- User Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="user_id" value="User Id" />
            <x-form.text-input name="user_id" :value="old('user_id', $enrollment?->user_id)" required placeholder="User Id" />
            <x-form.input-error :messages="$errors->get('user_id')" class="pt-3" />
        </div>

{{-- Series Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="series_id" value="Series Id" />
            <x-form.text-input name="series_id" :value="old('series_id', $enrollment?->series_id)" required placeholder="Series Id" />
            <x-form.input-error :messages="$errors->get('series_id')" class="pt-3" />
        </div>

{{-- Payment Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="payment_status" value="Payment Status" />
            <x-form.text-input name="payment_status" :value="old('payment_status', $enrollment?->payment_status)" required placeholder="Payment Status" />
            <x-form.input-error :messages="$errors->get('payment_status')" class="pt-3" />
        </div>

{{-- Amount Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="amount" value="Amount" />
            <x-form.text-input name="amount" :value="old('amount', $enrollment?->amount)" required placeholder="Amount" />
            <x-form.input-error :messages="$errors->get('amount')" class="pt-3" />
        </div>

{{-- Enrolled At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="enrolled_at" value="Enrolled At" />
            <x-form.text-input name="enrolled_at" :value="old('enrolled_at', $enrollment?->enrolled_at)" required placeholder="Enrolled At" />
            <x-form.input-error :messages="$errors->get('enrolled_at')" class="pt-3" />
        </div>

{{-- Expires At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="expires_at" value="Expires At" />
            <x-form.text-input name="expires_at" :value="old('expires_at', $enrollment?->expires_at)" placeholder="Expires At" />
            <x-form.input-error :messages="$errors->get('expires_at')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Enrollment' : 'Create Enrollment' }}
    </x-form.button>
</x-form.form>
