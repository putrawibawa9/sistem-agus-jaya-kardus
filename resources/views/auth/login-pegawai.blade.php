<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-center mb-6">Login Pegawai</h2>

        <form method="POST" action="{{ route('pegawai.login.store') }}">
            @csrf
            <!-- Email -->
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Login Button -->
            <div class="mt-6 flex justify-between items-center">
                <x-primary-button>
                    Login Pegawai
                </x-primary-button>

                <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:underline">Login sebagai Admin</a>
            </div>
        </form>
    </div>
</x-guest-layout>
