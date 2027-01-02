<x-layout>
    <main class="py-10">

        <section class="max-w-150 mx-auto mt-4 border-2 bg-white p-10 pb-4">
            <h1 class="mb-4 text-3xl font-bold">
                Faça login
            </h1>
            <p>
                Insira seus dados para acessar
            </p>

            <form action="{{ route('auth.login') }}" method="POST" class="flex flex-col">
                @csrf

                <div class="mb-2 flex flex-col gap-2">
                    <label for="email">
                        Email
                    </label>
                    <input type="email" name="email" placeholder="your@email.com"
                        class="@error('email')
                    border-red-500
                    @enderror border-2 bg-white p-2">
                    @error('email')
                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-4 flex flex-col gap-2">
                    <label for="password">
                        Senha
                    </label>
                    <input type="password" name="password" placeholder="********"
                        class="@error('password')
                    border-red-500
                    @enderror border-2 bg-white p-2">
                    @error('password')
                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="border-2 bg-white p-2">Entrar</button>
            </form>

            <p class="mt-3 text-center">
                Ainda não tem uma conta?
                <a href="{{ route('site.register') }}" class="underline transition hover:opacity-50">Registre-se</a>
            </p>

        </section>
    </main>

</x-layout>
