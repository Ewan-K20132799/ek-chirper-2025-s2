<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <article class="w-md mx-auto p-4">
            <header class="">
                <h3 class="text-3xl text-sky-700">Welcome to Chirper</h3>
            </header>
            <form action="{{ route('chirps.store') }}"
                  method="post">

                @csrf

                <textarea
                    name="message"
                    placeholder="{{ __('What\'s on your mind?') }}"
                    rows="4"
                    class="block w-full border-gray-300
                    p-2 bg-white
                    focus:border-indigo-300 focus:ring-indigo-200
                     focus:ring-opacity-50
                     rounded-sm shadow-md">{{ old('message')??null }}</textarea>

                <x-input-error :messages="$errors->get('message')" class="mt-2"/>
                <x-primary-button class="mt-4">{{ __('Chirp!') }}</x-primary-button>

            </form>

            <section>
                <p>The latest chirps!</p>

            </section>
        </article>
    </div>
</x-app-layout>
