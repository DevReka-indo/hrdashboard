@extends('layouts.app')

@section('title', 'Login PIN')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg border-0" style="width: 380px; border-radius: 20px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" style="width: 70px;">
                <h4 class="mt-3 fw-bold text-dark">Masukkan PIN</h4>
                <p class="text-muted">Akses halaman dinas dengan PIN rahasia</p>
            </div>

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="alert alert-danger text-center py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.pin.process') }}" method="POST" id="pinForm">
                @csrf
                <div class="d-flex justify-content-between mb-4">
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                    <input type="password" maxlength="1" name="pin[]" class="form-control form-control-lg text-center pin-input" required>
                </div>

                <input type="hidden" name="pin" id="pinValue">

                <button type="submit" class="btn btn-primary w-100 fw-bold">Login</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const inputs = document.querySelectorAll('.pin-input');
    const pinForm = document.getElementById('pinForm');
    const pinValue = document.getElementById('pinValue');

    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === "Backspace" && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    pinForm.addEventListener('submit', () => {
        let pin = '';
        inputs.forEach(input => pin += input.value);
        pinValue.value = pin;
    });
</script>
@endpush
@endsection
