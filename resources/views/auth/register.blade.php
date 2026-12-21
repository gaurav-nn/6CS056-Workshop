<x-layouts.app title="Register">
    <div class="mx-auto my-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h1 class="mb-6 text-center text-2xl font-bold text-gray-900 md:text-3xl">Register</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <button type="submit" class="inline-block w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>

            <p class="text-center text-sm">
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Already have an account?</a>
            </p>
        </form>
    </div>
</x-layouts.app>