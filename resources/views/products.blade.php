@extends('layouts.app')

@section('title', 'Productes - Luxury Store')

@section('styles')
<style>
    .header-section {
        margin-bottom: 3rem;
    }

    .header-section h2 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .header-section p {
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        overflow: hidden;
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: var(--primary);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .product-image {
        height: 200px;
        background: rgba(255,255,255,0.03);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        position: relative;
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-category {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .product-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: var(--secondary);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        background: var(--glass);
        border: 2px dashed var(--glass-border);
        border-radius: 30px;
        grid-column: 1 / -1;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: var(--text-muted);
        max-width: 500px;
        margin: 0 auto 2rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="header-section fade-in">
        <h2>Els Nostres <span class="text-gradient">Productes</span></h2>
        <p>Explora la nostra col·lecció exclusiva. Actualment estem configurant la connexió amb la base de dades Oracle.</p>
    </div>

    <div class="product-grid">
        <!-- Estat buit tal com s'ha demanat -->
        <div class="empty-state fade-in" style="animation-delay: 0.2s;">
            <div class="empty-state-icon">📦</div>
            <h3>Encara no hi ha productes</h3>
            <p>La llista de productes està buida actualment. Estem preparant el sistema SQL per carregar el catàleg directament des d'Oracle.</p>
            <a href="{{ route('home') }}" class="btn btn-outline">Tornar a l'inici</a>
        </div>

        {{-- 
            Aquest bloc es podrà utilitzar quan hi hagi dades:
            @foreach($products as $product)
            <div class="product-card">
                <div class="product-image">🎁</div>
                <div class="product-content">
                    <div class="product-category">Electrònica</div>
                    <div class="product-title">Producte d'Exemple</div>
                    <div class="product-price">99.99 €</div>
                </div>
            </div>
            @endforeach
        --}}
    </div>
</div>
@endsection
