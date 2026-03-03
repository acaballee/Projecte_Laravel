@extends('layouts.app')

@section('title', 'Projecte Laravel - Inici')

@section('styles')
<style>
    .hero {
        text-align: center;
        padding: 6rem 0;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero h1 {
        font-size: 4rem;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        font-weight: 800;
    }

    .hero p {
        font-size: 1.25rem;
        color: var(--text-muted);
        margin-bottom: 2.5rem;
        line-height: 1.6;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 4rem;
    }

    .feature-card {
        background: var(--glass);
        padding: 2.5rem;
        border-radius: 24px;
        border: 1px solid var(--glass-border);
        transition: 0.3s;
        text-align: left;
    }

    .feature-card:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateY(-5px);
        border-color: var(--primary);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: rgba(99, 102, 241, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        color: var(--primary);
    }

    .feature-card h3 {
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .feature-card p {
        color: var(--text-muted);
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .hero h1 { font-size: 2.5rem; }
    }
</style>
@endsection

@section('content')
<div class="container">
    <section class="hero fade-in">
        <h1>Benvingut a la teva <span class="text-gradient">Nova Experiència</span> Digital</h1>
        <p>Aquesta és una landing page professional construïda amb Laravel, preparada per a ser connectada amb Oracle Database i gestionar els teus productes de forma eficient.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="{{ route('products') }}" class="btn btn-primary">Veure Productes</a>
            <a href="#" class="btn btn-outline">Documentació</a>
        </div>
    </section>

    <div class="features">
        <div class="feature-card fade-in" style="animation-delay: 0.2s;">
            <div class="feature-icon">🚀</div>
            <h3>Alt Rendiment</h3>
            <p>Optimitzat amb Laravel per oferir una velocitat de càrrega instantània i una experiència d'usuari fluida.</p>
        </div>
        <div class="feature-card fade-in" style="animation-delay: 0.4s;">
            <div class="feature-icon">🛡️</div>
            <h3>Oracle Ready</h3>
            <p>Arquitectura preparada per a la integració amb Oracle SQL i PL/SQL per a una gestió de dades robusta.</p>
        </div>
        <div class="feature-card fade-in" style="animation-delay: 0.6s;">
            <div class="feature-icon">✨</div>
            <h3>Disseny Premium</h3>
            <p>Una interfície moderna, neta i totalment responsive que s'adapta a qualsevol dispositiu.</p>
        </div>
    </div>
</div>
@endsection
