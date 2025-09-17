@extends('layouts.portfolio')

@section('title', $about['name'] . ' - Portfolio')

@section('content')


<section class="hero-section">
<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">About Me</h2>
        @foreach($about as $abouts)
            <p>{{ $abouts }}</p>
        @endforeach
        <!-- About content -->

    </div>
</section>
</section>
@endsection