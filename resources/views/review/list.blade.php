@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">

            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    All Reviews
                </div>
                <div class="pb-0 card-body">
                    <table class="table mt-3 table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Book</th>
                                <th>Reviewer</th>
                                <th>Review</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th width="100">Date</th>

                            </tr>
                            <tbody>
                                @foreach($reviews as $review)
                                <tr>
                                    <td>{{ $review->name }}</td>
                                    <td>{{ $review->uname }}</td>
                                    <td>{{ $review->review }}</td>
                                    <td>{{ $review->rating }}</td>
                                    <td>
                                <input data-id="{{$review->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle"
                            data-on="Active" data-off="InActive" {{ $review->status ? 'checked' : '' }}>

                                    </td>
                                    <td>
                                       {{ $review->date }}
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

@section('customJs')
<script>

$(function() {
$('.toggle-class').change(function() {
    var status = $(this).prop('checked') == true ? 1 : 0;
    var review_id = $(this).data('id');
    //alert(review_id);
    $.ajax({
        type: "GET",
        dataType: "json",
        url: '{{ route("review.checkstatus") }}',
        data: {'status': status, 'review_id': review_id},

        success: function(data){

          console.log(data.success)

        }

    });

})

})
</script>
@endsection
