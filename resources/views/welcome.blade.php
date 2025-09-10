@extends('layout')


@section('users')
<form action="/" method="post">
    @csrf
    <select name="user_id">
        @foreach($users as $user)
        <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>
    <button type="submit">Select</button>
</form>
@endsection

@section('comments')
    @foreach($comments as $comment)
        <p>{{ $comment->content }}</p>
    @endforeach
@endsection
