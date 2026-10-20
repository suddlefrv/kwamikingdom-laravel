@extends('layouts.headscript')

@section('content')
    <!-- Header Başlangıç -->

    <!-- Header Bitiş -->
    <!-- Ana Content -->
    <div class="page-404 section--full-bg" data-bg="{{ asset('img/bg.png') }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-404__wrap" data-aos="fade-up">
                        <div class="page-404__content">
                            <h1 class="page-404__title">404</h1>
                            <p class="page-404__text">{{getWord("message", "404")}}</p>
                            <a href="{{url('/')}}" class="page-404__btn">{{getWord("goback", "404")}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Ana Content Bitiş -->




@endsection
