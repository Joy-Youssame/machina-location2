@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Connexion</h4>
            </div>
            <div class="card-body">
                @if(session('lockout'))
                    <div id="login-timer" class="alert alert-warning">
                        ⏳ Temps d'attente restant : <span id="countdown">{{ session('lockout') }}</span> secondes
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required
                               @if(session('lockout')) disabled @endif>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               @if(session('lockout')) disabled @endif>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" 
                            @if(session('lockout')) disabled @endif>
                        Se connecter
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('register') }}">Créer un compte</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(session('lockout'))
@section('scripts')
<script>
    let time = {{ session('lockout') }};
    const countdownElement = document.getElementById('countdown');
    const loginTimer = document.getElementById('login-timer');
    
    const countdown = setInterval(() => {
        time--;
        countdownElement.textContent = time;
        
        if (time <= 0) {
            clearInterval(countdown);
            loginTimer.style.display = 'none';
            // Réactiver les champs
            document.getElementById('email').disabled = false;
            document.getElementById('password').disabled = false;
            document.querySelector('button[type="submit"]').disabled = false;
        }
    }, 1000);
</script>
@endsection
@endif
@endsection