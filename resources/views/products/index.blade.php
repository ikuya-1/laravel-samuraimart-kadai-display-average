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

   <div class="col-9 mx-auto">
    <div class="container">
        @if ($category !== null)
            <a href="{{ route('products.index') }}">トップ</a>
            > <a href="#">{{ $major_category->name }}</a>
            > {{ $category->name }}

            <h1>{{ $category->name }}の商品一覧{{ $total_count }}件</h1>

        @elseif ($keyword !== null)
            <a href="{{ route('products.index') }}">トップ</a> > 商品一覧
            <h1>"{{ $keyword }}"の検索結果{{ $total_count }}件</h1>
        @endif
    </div>

    <div>
        Sort By
        @sortablelink('id', 'ID')
        @sortablelink('price', 'Price')
    </div>

    <div class="container mt-4">
        <div class="row w-100">

            @foreach($products as $product)
            <div class="col-3 mb-4">

                <a href="{{ route('products.show', $product) }}">
                    @if ($product->image)
                        <img src="{{ asset($product->image) }}" class="img-thumbnail">
                    @else
                        <img src="{{ asset('img/dummy.png') }}" class="img-thumbnail">
                    @endif
                </a>

                <div class="mt-2">
                    <p class="samuraimart-product-label">
                        {{ $product->name }}<br>
                        <label>￥{{ $product->price }}</label>
                    </p>

                    {{-- ⭐ 平均評価表示 --}}
                    @php
                        $avgScore = $product->reviews_avg_score ?? 0;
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

            </div>
            @endforeach

        </div>
    </div>

    <div class="d-flex justify-content-center mt-3" style="width: 20%;">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection
