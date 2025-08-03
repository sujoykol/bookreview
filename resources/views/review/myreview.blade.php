@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">
            @include("layouts.message")
            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    My Reviews
                </div>
                <div class="pb-0 card-body">
                    <table class="table mt-3 table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Book</th>
                                <th>Review</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th width="100">Date</th>
                                <th width="100">Action</th>
                            </tr>
                            <tbody>
                                @foreach($reviews as $review)
                                <tr>
                                    <td>{{ $review->name }}</td>
                                    <td>{{ $review->review }}</td>
                                    <td>{{ $review->rating }}</td>
                                    <td>
                                        @if($review->status ==1)
                                        Active
                                        @else
                                        In Active
                                        @endif
                                    </td>
                                    <td>
                                       {{ $review->date }}
                                    </td>
                                    <td>
                                        <a href="{{ route('review.edit',$review->id) }}" class="btn btn-primary btn-sm"><i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                        <a href="{{ route('review.delete',$review->id) }}" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach



                            </tbody>
                        </thead>
                    </table>
                    @if($reviews->isNotEmpty())
                    {{ $reviews->links() }}
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
