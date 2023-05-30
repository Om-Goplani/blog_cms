@extends('frontend.layout.app')

@section('content')

<!-- Blog Area
        ===================================== -->
<section id="blog" class="pt75 pb50">
    <div class="container">

        <div class="row">
            <div class="col-md-9">

                <div class="blog-three-mini">
                    <h2 class="color-dark"><a href="#">{{ $blog->title}}</a></h2>
                    <div class="blog-three-attrib">
                        <div><i class="fa fa-calendar"></i>{{ $blog->published_at->diffForHumans()}}</div> |
                        <div><i class="fa fa-pencil"></i><a href="#">{{ $blog->author->name }}</a></div> |
                        <div><i class="fa fa-comment-o"></i><a href="{{ route('frontend.category', $blog->category_id)}}">{{ $blog->category->name}}</a></div> |
                        <div><a href="#"><i class="fa fa-thumbs-o-up"></i></a>150 Likes</div> |
                        <div>
                            Share:  <a href="#"><i class="fa fa-facebook-official"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                            <a href="#"><i class="fa fa-pinterest"></i></a>
                        </div>
                    </div>

                    <img src="{{ asset($blog->image_path)}}" alt="Blog Image" class="img-responsive">
                    {!! $blog->body !!}
                    <div class="blog-post-read-tag mt50">
                        <i class="fa fa-tags"></i> Tags:
                        @foreach ($blogTags as $tag)
                            <a href="{{ route('frontend.tag', $tag->id)}}">{{ $tag->name}}</a>
                        @endforeach
                    </div>
                </div>

                <div class="blog-post-author mb50 pt30 bt-solid-1">
                    <img src="{{ asset('frontend/assets/img/other/photo-1.jpg')}}" class="img-circle" alt="image">
                    <span class="blog-post-author-name">John Boo</span> <a href="https://twitter.com/booisme"><i class="fa fa-twitter"></i></a>
                    <p>
                        Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur.
                    </p>
                </div>
            </div>
            @include('frontend.layout._sidebar')
        </div>
    </div>
</section>
