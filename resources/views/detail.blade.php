@extends('layouts.main')

@section('title', $recipe->title . ' - Rasa Nusantara')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12">
    <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
        <span class="text-primary font-bold uppercase tracking-wider">{{ $recipe->category->name }}</span>
        <span>•</span>
        <span>{{ $recipe->created_at->format('d F Y') }}</span>
    </div>

    <h1 class="text-4xl md:text-5xl font-[Arial] font-bold text-gray-900 mb-8 leading-tight">
        {{ $recipe->title }}
    </h1>

    @if($recipe->video_url)
        <div class="mb-8 rounded-xl overflow-hidden shadow-lg aspect-w-16 aspect-h-9">
            <iframe class="w-full h-[400px]" 
                    src="https://www.youtube.com/embed/{{ $recipe->video_url }}" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
            </iframe>
        </div>
        @else
        <div class="aspect-w-16 aspect-h-9 mb-10 font-[Arial] rounded-xl overflow-hidden shadow-lg">
        <img src="{{ asset($recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
        </div>
        @endif

    <div class="aspect-w-16 aspect-h-9 mb-10 font-[Arial] rounded-xl overflow-hidden shadow-lg">
    <img src="{{ asset($recipe->image) }}"alt="{{ $recipe->title }}" class="w-full h-full object-cover">
    </div>

    <div class="prose prose-lg font-[Arial] max-w-none text-gray-700 leading-relaxed">
        <p class="text-xl font-light text-gray-600 mb-8 border-l-4 border-primary pl-4 italic">
            "{{ $recipe->description }}"
        </p>
        
        <div class="recipe-content font-[Arial]">
            {!! $recipe->content !!}
        </div>
    </div>

    <div class="mt-12 pt-8 border-t border-gray-100">
    <a href="{{ route('home') }}" 
       class="inline-flex items-center px-6 py-3 rounded-button border border-gray-200 text-gray-600 hover:text-primary hover:border-primary hover:bg-primary/5 transition-all duration-300 group">
        <i class="ri-arrow-left-line mr-2 group-hover:-translate-x-1 transition-transform"></i> 
        Kembali ke Beranda
    </a>
    </div>
</div>
@endsection