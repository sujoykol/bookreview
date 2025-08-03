@extends("layouts.app")
@section("main")

<div class="container">
    <div class="my-5 row">
        @include('layouts.sidepanel')
        <div class="col-md-9">

            <div class="border-0 shadow card">
                <div class="text-white card-header">
                    Users List
                </div>

                <div class="pb-0 card-body">
                    @include("layouts.message")
                    <table class="table mt-3 table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Image</th>
                            </tr>
                            <tbody>
                                 @foreach ($users as $user )
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if(!empty($user->image))
                                        <img src="{{ asset("uploads/profile/thumb/".$user->image) }}"  alt="{{ $user->name }}" >
                                        @else
                                        <img src="{{ asset("uploads/profile/no-image.png") }}"  alt="No Image" >
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </thead>
                    </table>
                    @if($users->isNotEmpty())
                    {{ $users->links() }}
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
