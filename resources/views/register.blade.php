<x-layout>
    <main class="py-10">

        <section class="max-w-150 mx-auto mt-4 border-2 bg-white p-10 pb-4">
            <h1 class="mb-4 text-3xl font-bold">
                Registre-se
            </h1>
            <p>
                Insira seus dados para se registrar
            </p>

            <form action="{{ route('auth.register') }}" method="POST" class="flex flex-col">
                @csrf

                <div class="mb-2 flex flex-col gap-2">
                    <label for="name">
                        Nome
                    </label>
                    <input type="text" name="name" placeholder="Seu nome"
                        class="@error('name')
                    border-red-500
                    @enderror border-2 bg-white p-2">
                    @error('name')
                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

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

                <div class="mb-4 flex flex-col gap-2">
                    <label for="password_confirmation">
                        Repita sua senha
                    </label>
                    <input type="password" name="password_confirmation" placeholder="********"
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
                Já tem uma conta?
                <a href="{{ route('site.login') }}" class="underline transition hover:opacity-50">Faça Login</a>
            </p>

        </section>
    </main>

</x-layout>
