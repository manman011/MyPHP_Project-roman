@extends('layouts.portfolio')

@section('title', $project['name'] . ' - Portfolio')

@section('content')


<section class="hero-section">
<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">About Me</h2>
        @foreach($project as $project)
            <p>{{ $project}}</p>
        @endforeach
        <!-- About content -->
        
    </div>
</section>
</section>
@endsection