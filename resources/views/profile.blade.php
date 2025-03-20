<x-header />
@php
    $user = [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'email@example.com',
        'phone' => '0123456789',
        'address' => '123 Street, City'
    ];
@endphp

<article>
    <div class="profile-con">
        <div class="profile-con-sec1">
            <h1>Profile</h1>

            <form action="#" method="POST">
                @csrf
                <table>
                    <tr>
                        <td>Name:</td>
                        <td><input name="name" type="text" value="{{ $user['name'] }}" required></td>
                    </tr>

                    <tr>
                        <td>Email:</td>
                        <td><input name="email" type="email" value="{{ $user['email'] }}" required></td>
                    </tr>

                    <tr>
                        <td>Phone Number:</td>
                        <td><input name="phone" type="text" value="{{ $user['phone'] }}" required></td>
                    </tr>

                    <tr>
                        <td>Address:</td>
                        <td><input name="address" type="text" value="{{ $user['address'] }}" required></td>
                    </tr>
                </table>
                <button type="submit">Update</button>
            </form>
        </div>
    </div>
</article>

<x-footer />