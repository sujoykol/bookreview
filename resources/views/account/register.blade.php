@extends("layouts.app")
 @section("main")
 <section class="p-3 p-md-4 p-xl-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-7 col-xl-6 col-xxl-5">
                        <div class="border card border-light-subtle rounded-4">
                            <div class="p-3 card-body p-md-4 p-xl-5">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-5">
                                            <h4 class="text-center">Register Here</h4>
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('account.process') }}" method="POST">
                                    @csrf
                                    <div class="overflow-hidden row gy-3">
                                        <div class="col-12">
                                            <div class="mb-3 form-floating">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name"
                                        placeholder="Name" value="{{ old('name') }}" >
                                                <label for="text" class="form-label">Name</label>
                                                @error("name")
                                                <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3 form-floating">
                                                <input type="text" class="form-control @error('email') is-invalid @enderror"
                                                name="email" id="email" placeholder="name@example.com" value="{{ old("email") }}" >
                                                <label for="text" class="form-label">Email</label>
                                                @error("email")
                                                <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3 form-floating">
                                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                                 name="password" id="password" value="" placeholder="Password" >
                                                <label for="password" class="form-label">Password</label>
                                                @error("password")
                                                <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3 form-floating">
                                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                                name="password_confirmation" id="password_confirmation" value="{{ old('password_confirmation') }}" placeholder="Confirm Password" >
                                                <label for="password" class="form-label">Confirm Password</label>
                                                @error("password_confirmation")
                                                <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror

                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button class="py-3 btn bsb-btn-xl btn-primary" type="submit">Register Now</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row">
                                    <div class="col-12">
                                        <hr class="mt-5 mb-4 border-secondary-subtle">
                                        <div class="gap-2 d-flex gap-md-4 flex-column flex-md-row justify-content-center">
                                            <a href="{{ route('account.login') }}" class="link-secondary text-decoration-none">Click here to login</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endsection
