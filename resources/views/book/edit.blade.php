@extends("layouts.app")
@section("main")
<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">
            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Edit Book
                </div>
                <form action="{{ route('book.updatebook') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input value="{{ $book->name }}" type="text" class="form-control @error('title') is-invalid @enderror"
                         placeholder="Title" name="title" id="title"  />
                         <input type="hidden" name="id" value="{{ $book->id }}"/>
                         @error("title")
                         <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input value="{{ $book->author }}" type="text" class="form-control @error('author') is-invalid @enderror" placeholder="Author"  name="author" id="author"/>
                        @error("author")
                        <p class="invalid-feedback">{{ $message }}</p>
                       @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control"
                         placeholder="Description" cols="30" rows="5">{{ $book->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="Image" class="form-label">Image</label>
                        <input type="file" class="form-control"  name="image" id="image"/>
                        <br>
                        <img src="{{ asset("uploads/book/thumb/".$book->image) }}" alt="" class="w-25">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="1" {{ $book->status == 1 ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ $book->status == 0 ? 'selected' : '' }}>In Active
                            </option>
                        </select>
                    </div>

                    <button class="mt-3 btn btn-primary">Update</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


@endsection
