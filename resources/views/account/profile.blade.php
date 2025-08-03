@extends("layouts.app")
 @section("main")
 <div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')

        <div class="col-md-9">
           @include('layouts.message')
            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Profile
                </div>

                <form action={{ route('account.updateuserprofile') }} method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" value="{{ $users->name }}" class="form-control @error('name') is-invalid @enderror" placeholder="Name" name="name" id="name" />
                        @error("name")
                        <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Email</label>
                        <input type="email" value="{{ $users->email }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                         name="email" id="email"/>
                         @error("email")
                        <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                        <img src="{{ asset("uploads/profile/thumb/".Auth::user()->image) }}" class="mt-4 img-fluid" alt="Luna John" >
                        @error("image")
                        <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                    <button class="mt-2 btn btn-primary">Update</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>
@endsection
