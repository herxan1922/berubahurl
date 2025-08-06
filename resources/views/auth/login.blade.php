<x-guest-layout>
    <div id="app">
        <form id="loginForm">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required />
            </div>

            <!-- OTP (hidden awalnya) -->
            <div class="mt-4" id="otpField" style="display: none;">
                <x-input-label for="otp" :value="__('OTP Code')" />
                <x-text-input id="otp" type="text" name="otp" />
            </div>

            <!-- Button -->
            <div class="mt-4">
                <x-primary-button type="submit" id="submitBtn">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const otpField = document.getElementById('otpField');
        const app = document.getElementById('app');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);

            fetch("{{ route('login') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.step === 'otp') {
                    otpField.style.display = 'block';
                    submitBtn.textContent = 'Verifikasi OTP';
                } 
                else if (data.step === 'dashboard') {
                    app.innerHTML = data.html;
                    window.history.pushState({}, '', '/dashboard'); // ✅ Tambahan ini
                } 
                else if (data.error) {
                    alert(data.error);
                }
            })
            .catch(err => console.error(err));
        });
    </script>
</x-guest-layout>
