{{-- @dd($nome, $habits) --}}

<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
    <p>Olá, {{ $name }}</p>
    <p>Seus hábitos são:</p>
    <ul>

        @foreach ($habits as $habit)
            <li>{{ $habit }}</li>
        @endforeach

    </ul>
</div>
@auth
    <strong>Você está logado</strong>
@endauth

@guest
    <strong>Você não está logado</strong>
@endguest
