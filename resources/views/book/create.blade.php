@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">
            @include('layouts.message')
            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Add Book
                </div>
                <form action="{{route('book.post')}}" method="post" enctype="multipart/form-data">
                    @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" value="{{ old('title')}}" class="form-control @error('title') is-invalid @enderror" placeholder="Title" name="title" id="title" />
                        @error("title")
                         <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" value="{{ old('author') }}" class="form-control @error('author') is-invalid @enderror" placeholder="Author"  name="author" id="author"/>
                        @error("author")
                        <p class="invalid-feedback">{{ $message }}</p>
                       @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Description" cols="30" rows="5">
                            {{ old('description')}}
                        </textarea>
                    </div>

                    <div class="mb-3">
                        <label for="Image" class="form-label">Image</label>
                        <input type="file" class="form-control"  name="image" id="image"/>
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Block</option>
                        </select>
                    </div>


                    <button class="mt-2 btn btn-primary">Create</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


@endsection
