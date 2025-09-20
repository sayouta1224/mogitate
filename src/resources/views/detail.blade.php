@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css')}}">
@endsection

@section('content')
<div class="detail-form">
    <div class="detail-form__inner">
        <div class="detail-form__heading">
            <span class="detail__heading">商品一覧</span><span>&nbsp;&gt;&nbsp;{{ $product->name }}</span>
        </div>

        <div class="detail-form__content">
            <form action="/products/{productId}/update" method="post" enctype="multipart/form-data">
                @csrf

                <div class="detail-form__groups">
                    <div class="detail-form__groups-left">
                        <div class="detail-form__input">
                            <div class="preview">
                                <img id="preview" class="preview-img" src="" alt="" style="display: none;">
                            </div>
                            <input class="detail-form__input-image" type="file" name="image" onchange="previewImage(event)" value="{{ $product->image }}">
                            <p class="detail-form__error-message error-message">
                                @error('image')
                                {{ $message }}
                                @enderror
                            </p>
                        </div>
                    </div>
                    <script>
                        function previewImage(event) {
                            const reader = new FileReader();
                            reader.onload = function(){
                                const output = document.getElementById('preview');
                                output.src = reader.result;
                                output.style.display = 'block';
                            };
                            reader.readAsDataURL(event.target.files[0]);
                        }
                    </script>

                    <div class="detail-form__groups-right">
                        <div class="right-items">
                            <label class="detail-form__name-label">
                            商品名
                            </label>
                            <div class="detail-form__input">
                                <input class="detail-form__name-input" type="text" name="name" value="{{ $product->name }}">
                                <p class="detail-form__error-message error-message">
                                    @error('name')
                                    {{ $message }}
                                    @enderror
                                </p>
                            </div>
                        </div>
                        <div class="right-items">
                            <label class="detail-form__price-label">
                            値段
                            </label>
                            <div class="detail-form__input">
                                <input class="detail-form__price-input" type="text" name="price" value="{{ $product->price }}">
                                <p class="detail-form__error-message error-message">
                                    @error('price')
                                    {{ $message }}
                                    @enderror
                                </p>
                            </div>
                        </div>
                        <div class="right-items">
                            <label class="detail-form__label">
                            季節
                            </label>
                            <div class="detail-form__season-inputs">
                                @foreach($seasons as $season)
                                    <input class="detail-form__season-input" type="checkbox" name="season_ids[]" value="{{ $season->id }}" >
                                    <label class="season-label" for="{{ $season->id }}">{{ $season->name }}
                                    </label>
                                @endforeach
                                <p class="detail-form__error-message error-message">
                                    @error('season')
                                    {{ $message }}
                                    @enderror
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-form__group">
                    <label class="detail-form__label">
                    商品説明
                    </label>
                    <div class="detail-form__input">
                        <textarea class="detail-form__textarea" name="description" id="" value="{{ $product->description }}"></textarea>
                        <p class="detail-form__error-message error-message">
                            @error('description')
                            {{ $message }}
                            @enderror
                        </p>
                    </div>
                </div>

                <div class="detail-form__btn-inner btn-inner">
                    <a class="detail-form__back-btn back-btn" href="/products">戻る</a>
                    <input class="detail-form__send-btn send-btn" type="submit" value="変更を保存" name="send">
                </div>
            </form>

            <form action="/products/{productId}/delete" method="post">
                @method('DELETE')
                @csrf
                <div class="delete-btn">
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <button class="detail-form__btn-submit" type="submit">
                        <img src="../../strage/app/public/gomibako.png" alt="">
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
