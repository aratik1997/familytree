<x-guest-layout>
    {{-- Reached from Hisab's "Sign out" link: signing out needs a confirmed POST. --}}
    <div class="space-y-4">
        <h2 class="text-lg">{{ __('Sign out?') }}</h2>
        <p class="text-sm" style="color: var(--text-mid)">
            {{ __('This signs you out of The Khandani Legacy and of Hisab on this device.') }}
        </p>
        <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3">
            @csrf
            <x-primary-button>{{ __('Sign out') }}</x-primary-button>
            <a href="{{ rtrim((string) config('services.hisab.url', 'https://finance.khandanilegacy.com'), '/') }}/" class="text-sm underline">{{ __('Cancel') }}</a>
        </form>
    </div>
</x-guest-layout>
