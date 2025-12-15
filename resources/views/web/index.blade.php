@extends('layouts.app')

@section('content')
<div class="row">
   <div class="col-2">
       @component('components.sidebar', [
           'categories' => $categories,
           'major_categories' => $major_categories
       ])
        @endcomponent
   </div>

   <div class="col-9">

       {{-- ================= おすすめ商品 ================= --}}
       <h1>おすすめ商品</h1>
       <div class="row">

        @foreach ($recommend_products as $recommend_product)
            <div class="col-4 mb-4">

                <a href="{{ route('products.show', $recommend_product) }}">
                    @if ($recommend_product->image)
                        <img src="{{ asset($recommend_product->image) }}" class="img-thumbnail">
                    @else
                        <img src="{{ asset('img/dummy.png') }}" class="img-thumbnail">
                    @endif
                </a>

                <p class="samuraimart-product-label mt-2">
                    {{ $recommend_product->name }}<br>
                    <label>￥{{ $recommend_product->price }}</label>
                </p>

                {{-- ⭐ 平均評価 --}}
                @php
                    $avgScore = $recommend_product->reviews_avg_score ?? 0;
                    $avgStar  = round($avgScore);
                @endphp

                <p class="review-score-color mb-0">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $avgStar ? '★' : '☆' }}
                    @endfor
                    <span class="ml-1">
                        （{{ number_format($avgScore, 1) }}）
                    </span>
                </p>

            </div>
        @endforeach

       </div>

       {{-- ================= 新着商品 ================= --}}
       <div class="d-flex justify-content-between align-items-center">
           <h1>新着商品</h1>
           <a href="{{ route('products.index', ['sort' => 'id', 'direction' => 'desc']) }}">
               もっと見る
           </a>
       </div>

       <div class="row">

        @foreach ($recently_products as $recently_product)
            <div class="col-3 mb-4">

                <a href="{{ route('products.show', $recently_product) }}">
                    @if ($recently_product->image)
                        <img src="{{ asset($recently_product->image) }}" class="img-thumbnail">
                    @else
                        <img src="{{ asset('img/dummy.png') }}" class="img-thumbnail">
                    @endif
                </a>

                <p class="samuraimart-product-label mt-2">
                    {{ $recently_product->name }}<br>
                    <label>￥{{ $recently_product->price }}</label>
                </p>

                {{-- ⭐ 平均評価 --}}
                @php
                    $avgScore = $recently_product->reviews_avg_score ?? 0;
                    $avgStar  = round($avgScore);
                @endphp

                <p class="review-score-color mb-0">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $avgStar ? '★' : '☆' }}
                    @endfor
                    <span class="ml-1">
                        （{{ number_format($avgScore, 1) }}）
                    </span>
                </p>

            </div>
        @endforeach

       </div>

   </div>
</div>
@endsection
