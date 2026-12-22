@extends('layouts.app')

@section('title', '商品登録')

@section('content')
    <h1>商品登録</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>商品名</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>価格（円）</label>
        <input type="number" name="price" value="{{ old('price') }}">
        @error('price') <p class="error">{{ $message }}</p> @enderror

        <label>在庫数</label>
        <input type="number" name="stock" value="{{ old('stock') }}">
        @error('stock') <p class="error">{{ $message }}</p> @enderror

        <label>カテゴリー</label>
        <input type="text" name="category" value="{{ old('category') }}">
        @error('category') <p class="error">{{ $message }}</p> @enderror

        <label>説明</label>
        <textarea name="description" rows="5">{{ old('description') }}</textarea>

        <button type="submit">登録する</button>
    </form>

    <a href="{{ route('products.index') }}">一覧に戻る</a>
@endsection