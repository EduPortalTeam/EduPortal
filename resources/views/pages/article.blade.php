@extends('layouts.app')

@section('title', 'Education articles | BangaloreEducation.com')

@section('content')
<section class="page-hero"><div class="container"><x-breadcrumbs :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Articles', 'url' => route('site.articles')], ['label' => 'Article']]" /><span class="section-kicker">EDUCATION & CAREER GUIDANCE</span><h1>Article content is not published.</h1><p>Editorial articles will be available after the content service is connected.</p><span class="page-status"><span class="status-dot"></span> Content preview · no article text available</span></div></section>
<section class="section-block page-content"><div class="container"><div class="empty-state"><span class="empty-state-icon">B/E</span><h2>This guide is not available yet.</h2><p>No article content is associated with this address. We do not display fabricated advice or publication details.</p><a class="btn btn-dark" href="{{ route('site.articles') }}">Back to education guides ↗</a></div></div></section>
@endsection
