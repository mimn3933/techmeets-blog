@extends('layouts.app')

@section('title', '予約一覧')

@section('content')
    <h1>予約一覧</h1>

    @forelse ($reservations as $reservation)
        <article>
            <h2>{{ $reservation->event->title }}</h2>
            <p>{{ $reservation->name }}（{{ $reservation->email }}）／ {{ $reservation->people }}名</p>
            <p>希望日時：{{ $reservation->reserved_at->format('Y年m月d日 H:i') }}</p>

            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('キャンセルしますか？')">
                @csrf
                @method('DELETE')
                <button type="submit">キャンセル</button>
            </form>
        </article>
    @empty
        <p>予約がありません</p>
    @endforelse

    {{ $reservations->links('pagination::default') }}
@endsection