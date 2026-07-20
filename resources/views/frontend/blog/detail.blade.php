@extends('frontend.layouts.default')
@section('title', $blog->title)
@section('content')
<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-15">
                    <h2 class="title text-dark text-capitalize">Blog Details</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- blog-section start -->
<section class="blog-section pt-80 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="single-blog mb-30">
                    <div class="blog-thumb zoom-in d-block overflow-hidden mb-30">
                        <img src="{{ asset('uploads/blog/'.$blog->image) }}" alt="blog-thumb" style="width: 100%; border-radius: 10px;" />
                    </div>
                    <div class="blog-post-content">
                        <h3 class="title mb-15">
                            {{ $blog->title }}
                        </h3>
                        <h5 class="sub-title mb-20">
                            Posted by <span class="theme-color d-inline-block mx-1">Admin</span> {{ date('dS M Y', strtotime($blog->created_at)) }}
                        </h5>
                        <div class="text">
                            {!! $blog->description !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="blog-sidebar mb-30">
                    <h4 class="title mb-30">Recent Posts</h4>
                    <div class="recent-post-widget">
                        @foreach($recent_blogs as $recent)
                        <div class="recent-post d-flex align-items-center mb-20">
                            <div class="recent-post-thumb">
                                <a href="{{ URL::to('blog-detail/'.$recent->id) }}">
                                    <img src="{{ asset('uploads/blog/'.$recent->image) }}" alt="recent-post" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;" />
                                </a>
                            </div>
                            <div class="recent-post-content ms-3">
                                <h5 class="title mb-10">
                                    <a href="{{ URL::to('blog-detail/'.$recent->id) }}">{{ \Illuminate\Support\Str::limit($recent->title, 40) }}</a>
                                </h5>
                                <span class="date">{{ date('d M Y', strtotime($recent->created_at)) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- blog-section end -->
@endsection
