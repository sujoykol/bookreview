<div class="col-md-3">

    <div class="border-0 shadow-lg card">
        <div class="text-white card-header">
            Welcome, {{ Auth::user()->name }}
        </div>
        <div class="card-body">
            <div class="mb-3 text-center">
                <img src="{{ asset("uploads/profile/thumb/".Auth::user()->image) }}" class="img-fluid rounded-circle" alt="Luna John">
            </div>
            <div class="text-center h5">
                <strong>{{ Auth::user()->name }}</strong>
                <p class="mt-2 h6 text-muted">5 Reviews</p>
            </div>
        </div>
    </div>
    <div class="mt-3 border-0 shadow-lg card">
        <div class="text-white card-header">
            Navigation
        </div>
        <div class="card-body sidebar">
            <ul class="nav flex-column">
               @if(Auth::user()->role =='admin')
                <li class="nav-item">
                    <a href="{{ route("book.list") }}">Books</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('review.list') }}">Reviews</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.list') }}">Users</a>
                </li>
                @endif

                <li class="nav-item">
                    <a href="{{ route('account.profile') }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('review.myreview') }}">My Reviews</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('account.changepassword') }}">Change Password</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route("account.logout") }}">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</div>
