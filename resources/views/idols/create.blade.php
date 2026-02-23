@extends('layouts.app')

@section('title', 'Add Idol')
@section('nav_title', 'Idol Management')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    <h2 class="text-3xl font-bold mb-8 text-pink-400 drop-shadow-sm">
        ➕ เพิ่มข้อมูลไอดอล
    </h2>

    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-pink-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="{{ route('idols.store') }}" method="POST">
            @csrf

            {{-- วง --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    วง
                </label>

                <select
                    name="idl_bnd_id"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           @error('idl_bnd_id') border-red-400 @enderror"
                >
                    <option value="">-- เลือกวง --</option>
                    @foreach ($bands as $band)
                        <option value="{{ $band->id }}"
                            @selected(old('idl_bnd_id') == $band->id)>
                            {{ $band->bnd_name }}
                        </option>
                    @endforeach
                </select>

                @error('idl_bnd_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ชื่อไอดอล --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ชื่อไอดอล
                </label>

                <input
                    type="text"
                    name="idl_name"
                    value="{{ old('idl_name') }}"
                    placeholder="ชื่อไอดอล"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           @error('idl_name') border-red-400 @enderror"
                >

                @error('idl_name')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- อายุ --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    อายุ
                </label>

                <input
                    type="number"
                    name="idl_age"
                    value="{{ old('idl_age') }}"
                    placeholder="อายุ"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           @error('idl_age') border-red-400 @enderror"
                >

                @error('idl_age')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ตำแหน่ง --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ตำแหน่ง
                </label>

                <input
                    type="text"
                    name="idl_position"
                    value="{{ old('idl_position') }}"
                    placeholder="ตำแหน่ง"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           @error('idl_position') border-red-400 @enderror"
                >

                @error('idl_position')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- เชื้อชาติ --}}
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    เชื้อชาติ
                </label>

                <input
                    type="text"
                    name="idl_nation"
                    value="{{ old('idl_nation') }}"
                    placeholder="เชื้อชาติ"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           @error('idl_nation') border-red-400 @enderror"
                >

                @error('idl_nation')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('idols.index') }}"
                   class="px-5 py-2 rounded-xl text-sm font-semibold
                          bg-gray-400 hover:bg-gray-500
                          text-white transition">
                    ← Back
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-xl text-sm font-semibold
                               bg-pink-400 hover:bg-pink-500
                               text-white transition">
                    ✔ Submit
                </button>
            </div>

        </form>
    </div>
</div>

@endsection