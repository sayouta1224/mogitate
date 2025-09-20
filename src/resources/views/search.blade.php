@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css')}}">
@endsection

@section('content')
<div class="index-form">
    <div class="index-form__heading-items">
        <h2 class="index-form__heading content__heading">&quot;{{ $request->keyword }}&quot;の商品一覧</h2>
    </div>

    <div class="index-form__contents">
        <aside class="index-form__aside">
            <div class="index-form__aside-inner">
                <form class="index-form__search" action="/products/search" method="post">
                    @csrf
                    <input class="index-form__search-input" type="text" name="" placeholder="商品名で検索" value="{{$request->keyword}}">
                    <input class="index-form__search-btn" type="submit" value="検索">
                </form>
                <h3 class="index-form__select-heading">価格順で表示</h3>
                <div class="index-form__select-inner">
                    <select class="index-form__select" name="price_select" id="">
                        <option selected>価格で並べ替え</option>
                        <option value="">高い順に表示</option>
                        <option value="">低い順に表示</option>
                    </select>
                </div>
            </div>
        </aside>

        <div class="index-form__content">
            <div class="index-form__card-group">
                @foreach ($products as $product)
                <a class="index-form__card" href="{{ route('detail', ['productId' => $product->id]) }}" id="{{ $product->id }}">
                    <img src="{{ \Storage::url($product->image) }}" alt="" width="100%">
                    <p class="product-tag">
                        <span>{{ $product->name }}</span>
                        <span>¥{{ $product->price }}</span>
                    </p>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection