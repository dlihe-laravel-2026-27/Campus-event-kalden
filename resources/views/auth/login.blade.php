<x-layout title="Log in">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h3 mb-4">Log in</h1>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <x-input name="email" label="Email" type="email" />
                        <x-input name="password" label="Password" type="password" />

                        <button class="btn btn-primary w-100">Log in</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        New here? <a href="{{ route('register') }}">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout>