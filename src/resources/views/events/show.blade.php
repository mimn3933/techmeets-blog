@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>開催日時：{{ $event->starts_at->format('Y年m月d日 H:i') }}</p>
    <p>{!! nl2br(e($event->description)) !!}</p>

    <h2>予約する</h2>

    <form action="{{ route('reservations.store', $event) }}" method="POST">
        @csrf

        <label>名前</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>メールアドレス</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>人数</label>
        <input type="number" name="people" value="{{ old('people', 1) }}">
        @error('people') <p class="error">{{ $message }}</p> @enderror

        <label>希望日時</label>
        <input type="datetime-local" name="reserved_at" value="{{ old('reserved_at') }}">
        @error('reserved_at') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">予約する</button>
    </form>

    <a href="{{ route('events.index') }}">一覧に戻る</a>
@endsection