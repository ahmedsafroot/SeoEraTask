<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daily Report</title>
</head>
<body>
<h1>Daily Report - {{ $date }}</h1>

<h2>New Users</h2>
@if($newUsers->isEmpty())
    <p>No new users registered in the last 24 hours.</p>
@else
    <table border="1" style="border-collapse: collapse; width: 100%;">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Mobile Number</th>
            <th>Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($newUsers as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->mobile_number }}</td>
                <td>{{ $user->created_at->format('d/m/Y h:i A') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<h2>New Posts</h2>
@if($newPosts->isEmpty())
    <p>No new posts created in the last 24 hours.</p>
@else
    <table border="1" style="border-collapse: collapse; width: 100%;">
        <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Author</th>
            <th>Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($newPosts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ Str::limit($post->description, 512, '...') }}</td>
                <td>{{ $post->user ? $post->user->name : 'Unknown' }}</td>
                <td>{{ $post->created_at->format('d/m/Y h:i A') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<p>Generated on {{ $date }} at {{ Carbon\Carbon::now()->format('h:i A') }}</p>
</body>
</html>
