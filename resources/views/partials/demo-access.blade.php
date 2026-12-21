{{-- Acceso en un clic, visible solo en la máquina del desarrollador --}}
@guest
    @if(\App\Http\Controllers\AuthController::demoAvailable())
        <form action="{{ route('demo.login') }}" method="POST">
            @csrf
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-bold cursor-pointer">Entrar como demostración</button>
        </form>
    @endif
@endguest
