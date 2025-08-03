@extends("layouts.app")
@section("main")

<div class="container mt-3 ">
    <div class="mt-5 row justify-content-center d-flex">
        <div class="col-md-12">
            <a href="{{ route("home") }}" class="text-decoration-none text-dark ">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp; <strong>Back to books</strong>
            </a>
            <div class="mt-4 row">
                <div class="col-md-4">
                    <img src="{{ asset("uploads/book/".$book->image) }}" alt="" class="card-img-top">
                </div>
                <div class="col-md-8">
                    @include('layouts.message')
                    <h3 class="mb-3 h2">{{ $book->name }}</h3>
                    <div class="h4 text-muted">{{ $book->author }}</div>
                    <div class="ml-2 star-rating d-inline-flex" title="">
                        <span class="rating-text theme-font theme-yellow">5.0</span>
                        <div class="mx-2 star-rating d-inline-flex" title="">
                            <div class="back-stars ">
                                <i class="fa fa-star " aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>

                                <div class="front-stars" style="width: 100%">
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <span class="theme-font text-muted">(0 Review)</span>
                    </div>

                    <div class="mt-3 content">
                      {{ $book->description }}
                    </div>

                    <div class="pt-2 col-md-12">
                        <hr>
                    </div>

                    <div class="mt-4 row">
                        <div class="col-md-12">
                            <h2 class="mb-4 h3">Readers also enjoyed</h2>
                        </div>
                        @foreach($relatedbooks as $rbook)
                        <div class="mb-4 col-md-4 col-lg-4">
                            <div class="border-0 shadow-lg card">
                               <a href="{{ route('detail',$rbook->id) }}"> <img src="{{ asset("uploads/book/thumb/".$rbook->image) }}" alt=""
                                 class="card-img-top"></a>
                                <div class="card-body">
                                    <h3 class="h4 heading">{{ $rbook->name }}</h3>
                                    <p>{{ $rbook->author }}</p>
                                    <div class="ml-2 star-rating d-inline-flex" title="">
                                        <span class="rating-text theme-font theme-yellow">0.0</span>
                                        <div class="mx-2 star-rating d-inline-flex" title="">
                                            <div class="back-stars ">
                                                <i class="fa fa-star " aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>

                                                <div class="front-stars" style="width: 70%">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="theme-font text-muted">(0)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach




                    </div>
                    <div class="pt-2 col-md-12">
                        @include("layouts.message")
                        <hr>
                    </div>
                    <div class="pb-5 row">
                        <div class="mt-4 col-md-12">
                            <div class="d-flex justify-content-between">
                                <h3>Reviews</h3>
                                <div>
                                    @if(Auth::check())
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        Add Review
                                      </button>
                                      @else
                                      <a href={{ route("account.login") }}  class="btn btn-primary">Add Review</a>
                                      @endif

                                </div>
                            </div>

                            @foreach($reviews as $review)

                            <div class="my-4 border-0 shadow-lg card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-3">{{  $review->author }}</h4>
                                        <span class="text-muted">8 Apr, 2024</span>
                                    </div>

                                    <div class="mb-3">
                                        <div class="star-rating d-inline-flex" title="">
                                            <div class="star-rating d-inline-flex " title="">
                                                <div class="back-stars ">
                                                    <i class="fa fa-star " aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>

                                                    <div class="front-stars" style="width: 70%">
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="content">
                                        <p> {{ $review->review }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade " id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Review for <strong>{{ $book->name }}</strong></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="reviewForm" name="reviewForm">
                <input type="hidden" name="book_id" value="{{ $book->id }}"/>
            <div class="modal-body">

                    <div class="mb-3">
                        <label for="" class="form-label">Review</label>
                        <textarea name="review" id="review" class="form-control" cols="5" rows="5" placeholder="Review"></textarea>
                        <p class="invalid-feedback" id="review-error"></p>
                    </div>
                    <div class="mb-3">
                        <label for=""  class="form-label">Rating</label>
                        <select name="rating" id="rating" class="form-control">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection
@section('customJs')
<script>

        $("#reviewForm").submit(function(e) {
            e.preventDefault();
             $.ajax({
                type: "POST",
                url: '{{  route("book.reviewSave") }}',
                data: $('#reviewForm').serializeArray(),
                dataType: "json",
                headers: {
                'X-CSRF-TOKEN': '{{  csrf_token() }}'
            },
                success: function (response) {

                    if(response.status == false){
                        var errors = response.errors;
                        if (errors.review) {
                            $("#review").addClass('is-invalid');
                            $("#review-error").html(errors.review);
                        } else {
                            $("#review").removeClass('is-invalid');
                            $("#review-error").html('');
                        }
                    }
                    else {
                        window.location.href='{{ route("detail",$book->id) }}'
                    }
                }
             });


        })
    </script>


@endsection
