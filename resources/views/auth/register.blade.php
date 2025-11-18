@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Création de compte</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" onkeyup="validatePassword(this.value)" required>
                        <div id="password-errors" class="mt-2">
                            @if ($errors->has('password'))
                                <div class="alert alert-danger">
                                    @foreach($errors->get('password') as $error)
                                        <p class="mb-1">{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}">Déjà un compte ? Se connecter</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function validatePassword(password) {
    const errors = [];
    const success = [];
    
    if (password.length < 14) {
        errors.push("14 caractères minimum");
    } else {
        success.push("14 caractères minimum");
    }
    
    if (!/[a-z]/.test(password)) {
        errors.push("1 minuscule minimum");
    } else {
        success.push("1 minuscule minimum");
    }
    
    if (!/[A-Z]/.test(password)) {
        errors.push("1 majuscule minimum");
    } else {
        success.push("1 majuscule minimum");
    }
    
    if (!/[0-9]/.test(password)) {
        errors.push("1 chiffre minimum");
    } else {
        success.push("1 chiffre minimum");
    }
    
    if (!/[@#$%^&*!]/.test(password)) {
        errors.push("1 caractère spécial minimum (@ # $ % ^ & * !)");
    } else {
        success.push("1 caractère spécial minimum");
    }
    
    let html = '';
    success.forEach(msg => {
        html += `<p class="mb-1 small text-success">✅ ${msg}</p>`;
    });
    errors.forEach(msg => {
        html += `<p class="mb-1 small text-danger">❌ ${msg}</p>`;
    });
    
    document.getElementById('password-errors').innerHTML = html;
}
</script>
@endsection
@endsection