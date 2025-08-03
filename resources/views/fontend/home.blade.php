@extends("layouts.app")
@section("main")

<div class="container pb-5 mt-3">
    <div class="mt-5 row justify-content-center d-flex">
        <div class="col-md-12">
            <div class="d-flex justify-content-between">
                <h2 class="mb-3">Books</h2>
                <div class="mt-2">
                    <a href="{{ route('home') }}" class="text-dark">Clear</a>
                </div>
            </div>
            <div class="border-0 shadow-lg card">
                <form action="{{ url('/') }}" method="GET">
                <div class="card-body">
                    <div class="row">

                        <div class="col-lg-11 col-md-11">
                            <input type="text"name="search" value="{{ Request::get('search') }}" class="form-control form-control-lg" placeholder="Search by title">
                        </div>
                        <div class="col-lg-1 col-md-1">
                            <button class="btn btn-primary btn-lg w-100" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
            <div class="mt-4 row">
                @foreach($books as $book)
                <div class="mb-4 col-md-4 col-lg-3">
                    <div class="border-0 shadow-lg card">
                        <a href="{{ route('detail',$book->id) }}">
                        <img src="{{ asset("uploads/book/".$book->image) }}" alt="" class="card-img-top">
                        </a>
                        <div class="card-body">

                             <h3 class="h4 heading">{{ $book->name }}</h3>
                            <p>{{ $book->author  }}</p>
                            <div class="ml-2 star-rating d-inline-flex" title="">
                                <span class="rating-text theme-font theme-yellow">0.0</span>
                                <div class="mx-2 star-rating d-inline-flex" title="">
                                    <div class="back-stars ">
                                        <i class="fa fa-star " aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>

                                        <div class="front-stars" style="width: 0%">
                                            <i class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <span class="theme-font text-muted">(0 Reviews)</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                {{ $books->links() }}

            </div>
        </div>
    </div>
</div>
@endsection
