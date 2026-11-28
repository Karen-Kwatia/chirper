<x-layout>
    <x-slot:title>
        Login
    </x-slot:title>

    <div class="max-w-md mx-auto">
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">

                <h1 class="text-2xl font-bold text-center">Sign In</h1>

                <form method="POST" action="/login">
                    @csrf

                    <div class="form-control mt-4">
                        <label class="label">
                            <span class="label-text">Email</span>
                        </label>

                        <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full"
                            required>

                        @error('email')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control mt-4">
                        <label class="label">
                            <span class="label-text">Password</span>
                        </label>

                        <input type="password" name="password" class="input input-bordered w-full" required>

                        @error('password')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-6">
                        Sign In
                    </button>
                </form>

                <p class="text-center mt-4 text-sm">
                    Don't have an account?
                    <a href="/register" class="link link-primary">Sign Up</a>
                </p>

            </div>
        </div>
    </div>
</x-layout>