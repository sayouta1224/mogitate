@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="register-form">
    <h2 class="register-form__heading content__heading">商品登録</h2>
    <div class="register-form__inner">
        <form action="/products/register" method="post" enctype="multipart/form-data">
            @csrf
            <div class="register-form__group">
                <label class="register-form__label">
                    商品名<span class="register-form__required form__required">必須</span>
                </label>
                <div class="register-form__input">
                    <input class="register-form__input-name" type="text" name="name" placeholder="商品名を入力">
                    <p class="register-form__error-message error-message">
                        @error('name')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    値段<span class="register-form__required form__required">必須</span>
                </label>
                <div class="register-form__input">
                    <input class="register-form__input-price" type="text" name="price" placeholder="値段を入力">
                    <p class="register-form__error-message error-message">
                        @error('price')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    商品画像<span class="register-form__required form__required">必須</span>
                </label>
                <div class="register-form__input">
                    <div class="preview">
                        <img id="preview" class="preview-img" src="" alt="" style="display: none;">
                    </div>
                    <input class="register-form__input-image" type="file" name="image" onchange="previewImage(event)">
                    <p class="register-form__error-message error-message">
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

            <div class="register-form__group">
                <label class="register-form__label">
                    季節<span class="register-form__required form__required">必須</span><span class="register-form__multiple">複数選択可</span>
                </label>
                <div class="register-form__season-inputs">
                    @foreach($seasons as $season)
                        <input class="register-form__season-input" type="checkbox" name="season_ids[]" value="{{ $season->id }}">
                        <label class="season-label" for="{{ $season->id }}">{{ $season->name }}
                        </label>
                    @endforeach
                    <p class="register-form__error-message error-message">
                        @error('season')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    商品説明<span class="register-form__required form__required">必須</span>
                </label>
                <div class="register-form__input">
                    <textarea class="register-form__textarea" name="description" id="" placeholder="商品の説明を入力"></textarea>
                    <p class="register-form__error-message error-message">
                        @error('description')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
            </div>
            <div class="register-form__btn-inner btn-inner">
                <a class="register-form__back-btn back-btn" href="/products">戻る</a>
                <input class="register-form__send-btn send-btn" type="submit" value="登録" name="send">
            </div>
        </form>
    </div>
</div>
@endsection