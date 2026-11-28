@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkfold offers black & white copies, digital color, spiral binding, large scans, self-serve kiosks, and rush packets across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['bw-copies','B&W Copies','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['digital-color','Digital Color','https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80'],
                ['spiral-binding','Spiral Binding','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['large-scan','Large Scan','https://images.unsplash.com/photo-1503694978374-8a2fa686963a?auto=format&fit=crop&w=1600&q=80'],
                ['self-serve-kiosk','Self-Serve Kiosk','https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1600&q=80'],
                ['rush-packet','Rush Packet','https://images.unsplash.com/photo-1626785774573-4b7993143464?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
