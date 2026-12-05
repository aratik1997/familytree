<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="eyebrow">{{ __('The Khandani Legacy') }}</p>
            <h2 class="text-2xl mt-1">{{ __('Selfcare') }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="card p-6 space-y-4">
                <p class="eyebrow">{{ __('Health for the whole family') }}</p>
                <h3 class="font-serif text-xl">{{ __('Khandani Selfcare') }}</h3>
                <p style="color: var(--text-mid)">
                    {{ __('Track your health and your family\'s: blood sugar, weight, diet, exercise, medical files, appointments and check-ups. Your health records are private to your account.') }}
                </p>
                <p style="color: var(--text-mid)">
                    {{ __('You are already signed in to the family tree, so Selfcare opens without a second sign-in. Your Selfcare account is created the first time you open it.') }}
                </p>
                <div>
                    <a href="{{ route('selfcare.open') }}" class="btn btn-primary">
                        {{ __('Open Selfcare') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
