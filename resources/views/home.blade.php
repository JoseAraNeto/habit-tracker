<x-layout>
    <main class="py-10">
        <h1>
            Veja seus hábitos
        </h1>
        @auth
            <P>
                Bem vindo(a), {{ auth()->user()->name }}
            </P>
        @endauth
    </main>

</x-layout>
