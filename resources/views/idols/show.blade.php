@extends('layouts.app')

@section('title', 'Idol Detail')
@section('nav_title', 'Idol Management')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-purple-400 drop-shadow-sm">
            🎤 Idol Detail
        </h2>

        <a
            href="{{ route('idols.index') }}"
            class="px-5 py-2 rounded-xl text-xs font-semibold text-white
                   bg-gradient-to-r from-gray-400 to-gray-500
                   hover:from-gray-500 hover:to-gray-600
                   shadow hover:shadow-md
                   transition-all duration-300"
        >
            ← Back
        </a>
    </div>

    {{-- Detail Card --}}
    <div
        class="bg-white/80 backdrop-blur
               rounded-2xl shadow-xl
               border border-purple-100
               px-8 py-6
               animate-slide-up"
    >
        <dl class="divide-y divide-purple-100">

            {{-- คีย์หลัก --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    คีย์หลัก
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    {{ $idol->id }}
                </dd>
            </div>

            {{-- ชื่อวง --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อวง
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $idol->band?->bnd_name }}
                </dd>
            </div>

            {{-- ชื่อไอดอล --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อ
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    {{ $idol->idl_name }}
                </dd>
            </div>

            {{-- อายุ --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    อายุ
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $idol->idl_age }} ปี
                </dd>
            </div>

            {{-- ตำแหน่ง --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ตำแหน่ง
                </dt>
                <dd class="text-sm text-green-600 font-semibold">
                    {{ $idol->idl_position }}
                </dd>
            </div>

            {{-- เชื้อชาติ --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    เชื้อชาติ
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $idol->idl_nation }}
                </dd>
            </div>

        </dl>
    </div>
</div>

@endsection