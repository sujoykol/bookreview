@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">

            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Books
                </div>

                <div class="pb-0 card-body">
                 <div class="d-flex justify-content-between">
                    <a href="{{ route('book.create') }}" class="btn btn-primary">Add Book</a>
                    <form action="{{ route("book.list") }}" method="GET">
                    <div class="d-flex">
                        <input type="text" name="search" class="form-control" placeholder="Keywords"/>
                        <button type="submit" class="btn btn-primary ms-2">Search</button>
                    </div>
                </form>

                 </div>


                    @include("layouts.message")
                    <table class="table mt-3 table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th width="150">Action</th>
                            </tr>
                            <tbody>
                                 @foreach ($books as $book )


                                <tr>
                                    <td>{{ $book->name }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>3.0 (3 Reviews)</td>
                                    <td><input data-id="{{$book->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active"
                                        data-off="InActive" {{ $book->status ? 'checked' : '' }}></td>

                                    <td>
                                        <a href="#" class="btn btn-success btn-sm"><i class="fa-regular fa-star"></i></a>
                                        <a href="{{  route('book.edit', $book->id) }}" class="btn btn-primary btn-sm"><i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                        <a href="{{ route('book.delete', $book->id) }}" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                                @endforeach





                            </tbody>
                        </thead>
                    </table>
                    @if($books->isNotEmpty())
                    {{ $books->links() }}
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
    var book_id = $(this).data('id');
   // alert(book_id);
    $.ajax({
        type: "GET",
        dataType: "json",
        url: '{{ route("book.checkstatus") }}',
        data: {'status': status, 'id': book_id},
        success: function(data){
          console.log(data.success)
        }

    });

})

})
</script>
@endsection
