@extends('layout')

@section('title', 'Mot de passe oublié')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="mb-4">Mot de passe oublié</h1>

            <div class="card">
                <div class="card-body">
                    <p class="text-muted">
                        Saisis ton email. Si un compte existe, on t’enverra un lien de réinitialisation.
                    </p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Envoyer le lien
                        </button>
                    </form>

                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('login') }}" class="small">Retour connexion</a>
                        <a href="{{ route('register') }}" class="small">Créer un compte</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

