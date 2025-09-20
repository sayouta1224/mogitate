@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css')}}">
@endsection

@section('content')
<div class="index-form">
    <div class="index-form__heading-items">
        <h2 class="index-form__heading content__heading">商品一覧</h2>
        <a class="heading__link" href="/register">+ 商品を追加</a>
    </div>

    <div class="index-form__contents">
        <aside class="index-form__aside">
            <div class="index-form__aside-inner">
                <form class="index-form__search" action="/products/search" method="post">
                    @csrf
                    <input class="index-form__search-input" type="text" name="keyword" placeholder="商品名で検索">
                    <input class="index-form__search-btn" type="submit" value="検索">
                </form>
                <h3 class="index-form__select-heading">価格順で表示</h3>
                <form class="index-form__select-inner" action="/products" method="get">
                    <select class="index-form__select" name="option" onchange="this.form.submit()">
                        <option value="" selected>価格で並べ替え</option>
                        <option value="1">高い順に表示</option>
                        <option value="2">低い順に表示</option>
                    </select>
                </form>

                <div class="modal" id="product__price-desc">
                    <a href="" class="modal-overlay"></a>
                    <div class="modal__inner">
                        <div class="modal__content">
                            <label class="modal-form__label" for="">高い順に表示</label>
                        </div>
                        <a href="#" class="modal__close-btn">×</a>
                    </div>
                </div>
                <div class="modal" id="product__price-asc">
                    <div class="modal__inner">
                        <div class="modal__content">
                            <label class="modal-form__label" for="">低い順に表示</label>
                        </div>
                        <a href="#" class="modal__close-btn">×</a>
                    </div>
                </div>
            </div>
        </aside>

        @if(isset($result))
        <p>{{ $result }}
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
        </p>
        @endif

        <div class="index-form__paginate">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection