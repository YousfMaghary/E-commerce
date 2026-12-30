@extends('layout.front')
@section('content')
    <style>
        .btn-details {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 10px 28px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-details:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(111, 66, 193, 0.5);
        }

        .btn-shop {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 12px 38px;
            font-size: 1.2rem;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-shop:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(111, 66, 193, 0.5);
        }

        .product-title {
            font-weight: bold;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #3d8bfd, #a370f7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 12px;
        }
    </style>
    @php
        $slides = [
            [
                'title' => 'أهلاً بك في متجرنا',
                'text' => 'كل ما تحتاجه في مكان واحد.',
                'btn' => 'تسوق الآن',
                'url' => '#products',
            ],
            [
                'title' => 'منتجات مختارة بعناية',
                'text' => 'جودة عالية وأسعار مناسبة.',
                'btn' => 'شاهد المنتجات',
                'url' => '#products',
            ],
            [
                'title' => 'جديدنا وصل',
                'text' => 'تصفح أحدث المنتجات في المتجر.',
                'btn' => 'اكتشف المزيد',
                'url' => '#products',
            ],
        ];
    @endphp

    <div id="myCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($slides as $slide)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="d-flex flex-column justify-content-center align-items-center text-center text-white px-5"
                        style="height: 450px; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/slide' . $loop->iteration . '.jpg') }}') center / cover;">
                        <h1>{{ $slide['title'] }}</h1>
                        <p class="lead">{{ $slide['text'] }}</p>
                        <a class="btn btn-shop" href="{{ $slide['url'] }}">{{ $slide['btn'] }}</a>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">السابق</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">التالي</span>
        </button>
    </div>

    <div class="container marketing" id="products">
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 text-center">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                alt="{{ $product->name }}" style="height: 220px; object-fit: cover">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                style="height: 220px">لا توجد صورة</div>
                        @endif
                        <div class="card-body">
                            <h4 class="card-title product-title">{{ $product->name }}</h4>
                            <p class="card-text">{{ $product->description }}</p>
                            <a class="btn btn-details" href="#">عرض التفاصيل</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">لا توجد منتجات حالياً.</p>
            @endforelse
        </div>
        <hr class="my-5" />
    </div>
@endsection
