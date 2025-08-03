@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">
            @include('layouts.message')
            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Edit Review
                </div>
                <form action="{{route('review.update')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{ $review->id }}"/>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="author" class="form-label">Review</label>
                        <textarea name="review" id="review" class="form-control @error('review') is-invalid @enderror" placeholder="Description" cols="30" rows="5">
                            {{ $review->review }}
                        </textarea>
                        @error("review")
                         <p class="invalid-feedback">{{ $message }}</p>
                        @enderror

                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Rating</label>

                        <select name="rating" id="rating" class="form-control">
                            <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>1</option>
                            <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>2</option>
                            <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>3</option>
                            <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>4</option>
                            <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>5</option>
                        </select>
                    </div>


                    <button class="mt-2 btn btn-primary">Update</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


@endsection
