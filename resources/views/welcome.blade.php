@extends('layouts.app')

@section('title', 'Beranda - Tasty Food')

@section('content')

    {{-- Tambahkan CSS Smooth Scroll langsung di sini agar perpindahan halus --}}
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>

    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 gap-12 items-center bg-tasty-gray rounded-3xl mt-10">
        <div>
            <hr class="w-16 border-black border-2 mb-8">
            <h1 class="font-serif font-bold text-6xl leading-tight mb-6">
                HEALTHY<br>
                TASTY FOOD
            </h1>
            <p class="text-gray-600 leading-relaxed mb-10 max-w-lg">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.
            </p>
            {{-- PERBAIKAN: href diubah ke #tentang-kami agar scroll ke bawah --}}
            <a href="#tentang-kami" class="bg-black text-white text-xs font-bold uppercase tracking-widest px-10 py-4 hover:bg-gray-800 transition rounded inline-block">
                TENTANG KAMI
            </a>
        </div>
        <div>
            <img src="{{ asset('img/hero-plate.png') }}" alt="Hidangan Sehat Tasty Food" class="w-full h-auto">
        </div>
    </section>

    {{-- Section Tentang Kami --}}
    {{-- PERBAIKAN: Menambahkan id="tentang-kami" sebagai target anchor --}}
    <section id="tentang-kami" class="max-w-7xl mx-auto px-6 py-24 text-center">
        <hr class="w-16 border-black border-2 mb-8 mx-auto">
        <h2 class="font-bold text-4xl mb-6">TENTANG KAMI</h2>
        <p class="text-gray-600 leading-relaxed max-w-3xl mx-auto mb-16">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @for ($i = 0; $i < 4; $i++)
            <div class="relative rounded-2xl overflow-hidden shadow-lg group">
                <img src="{{ asset('img/makanan-' . $i . '.jpg') }}" alt="Makanan" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                <div class="absolute inset-0 bg-black/40 flex flex-col justify-end p-6 text-left text-white">
                    <h3 class="font-bold text-lg mb-2">LOREM IPSUM</h3>
                    <p class="text-xs text-gray-200">Keterangan singkat makanan sehat pilihan kami.</p>
                </div>
            </div>
            @endfor
        </div>
    </section>

    {{-- Section Galeri --}}
    <section class="bg-tasty-gray py-24 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="font-bold text-4xl mb-16">GALERI KAMI</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-16">
                @for ($i = 0; $i < 6; $i++)
                <div class="aspect-square bg-white rounded-2xl overflow-hidden shadow hover:shadow-xl transition-shadow">
                    <img src="{{ asset('img/galeri-' . $i . '.jpg') }}" alt="Galeri Food" class="w-full h-full object-cover">
                </div>
                @endfor
            </div>
            
            <a href="{{ url('/galeri') }}" class="bg-black text-white text-xs font-bold uppercase tracking-widest px-10 py-4 hover:bg-gray-800 transition rounded inline-block">
                LIHAT LEBIH BANYAK
            </a>
        </div>
    </section>

@endsection