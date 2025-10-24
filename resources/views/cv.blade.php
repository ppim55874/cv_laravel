@extends('layouts.main')

@section('content')
<div class="flex h-screen">

  <!-- SIDEBAR KIRI -->
  <div class="w-1/3 bg-blue-800 text-white flex flex-col items-center p-8 space-y-8">
    <img src="{{ asset('images/boboboy.jpg') }}" alt="Foto {{ $data['name'] }}" class="rounded-full w-40 h-40 object-cover border-4 border-white shadow-lg">
    <div class="text-center">
      <h1 class="text-2xl font-bold uppercase">{{ $data['name'] }}</h1>
    </div>

    <!-- Skills -->
    <div class="w-full">
      <h2 class="text-lg font-semibold border-b border-white pb-1 mb-2">RELEVANT SKILLS</h2>
      <ul class="list-disc ml-5 space-y-1 text-sm">
        @foreach($data['skills'] as $skill)
        <li>{{ $skill }}</li>
        @endforeach
      </ul>
    </div>

    <!-- Contact -->
    <div class="mt-auto w-full text-sm space-y-2">
      <p>📧 {{ $data['email'] }}</p>
      <p>📱 {{ $data['phone'] }}</p>
      <p>💼 {{ $data['linkedin'] }}</p>
      <p>📷 {{ $data['instagram'] }}</p>
    </div>
  </div>

  <!-- KONTEN KANAN -->
  <div class="w-2/3 bg-white p-10 overflow-y-auto">
    
    <!-- Profile -->
    <section class="mb-8">
      <h2 class="text-blue-700 font-bold text-lg border-b-2 border-blue-700 inline-block mb-3">PROFILE</h2>
      <p class="text-gray-700 leading-relaxed">{{ $data['profile'] }}</p>
    </section>

    <!-- Education -->
    <section class="mb-8">
      <h2 class="text-blue-700 font-bold text-lg border-b-2 border-blue-700 inline-block mb-3">EDUCATION HISTORY</h2>
      <ul class="list-disc ml-6 text-gray-700">
        @foreach($data['education'] as $edu)
        <li><strong>{{ $edu['school'] }}</strong> ({{ $edu['year'] }})</li>
        @endforeach
      </ul>
    </section>

    <!-- Experience -->
    <section class="mb-8">
      <h2 class="text-blue-700 font-bold text-lg border-b-2 border-blue-700 inline-block mb-3">EXPERIENCE</h2>
      @foreach($data['experience'] as $exp)
      <div class="mb-4">
        <p class="font-semibold text-gray-900">{{ $exp['title'] }} <span class="text-sm text-gray-600">({{ $exp['year'] }})</span></p>
        <p class="text-gray-700 text-sm mt-1">{{ $exp['desc'] }}</p>
      </div>
      @endforeach
    </section>

    <!-- Certifications -->
    <section>
      <h2 class="text-blue-700 font-bold text-lg border-b-2 border-blue-700 inline-block mb-3">CERTIFICATIONS</h2>
      <ul class="list-disc ml-6 text-gray-700">
        @foreach($data['certifications'] as $cert)
        <li><strong>{{ $cert }}</strong></li>
        @endforeach
      </ul>
    </section>

  </div>
</div>
@endsection
