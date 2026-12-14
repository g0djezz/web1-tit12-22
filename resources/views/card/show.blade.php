
@extends('layout.app')

@section('title', 'การ์ดถึง ' . $to)

@section('content')

<style>
    .card-wrapper {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 20px;
    }

    .card {
        width: 100%;
        max-width: 550px;
        padding: 45px 35px;
        background: linear-gradient(145deg, #222328, #17181c);
        border: 1px solid #393b42;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    .card h1 {
        color: #eeeeee;
        font-size: 30px;
        letter-spacing: 3px;
        margin-bottom: 15px;
    }

    .line {
        width: 55px;
        height: 3px;
        background: #999da8;
        margin: 20px auto 30px;
        border-radius: 5px;
    }

    .card h2 {
        color: #c4c6ce;
        font-size: 23px;
        margin-bottom: 25px;
    }

    .wish {
        background: #111214;
        border: 1px solid #383a40;
        border-radius: 12px;
        padding: 25px 20px;
        margin: 25px 0;
        color: #eeeeee;
        font-size: 18px;
        line-height: 1.8;
        word-wrap: break-word;
    }

    .from {
        color: #85878d;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .back-btn {
        display: inline-block;
        padding: 13px 28px;
        background: linear-gradient(135deg, #777b85, #c2c4ca);
        color: #111214;
        border-radius: 9px;
        font-weight: bold;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #eeeeee;
        transform: translateY(-3px);
    }

    .symbol {
        color: #999da8;
        font-size: 25px;
        margin-bottom: 10px;
    }
</style>

<div class="card-wrapper">

    <div class="card">

        <div class="symbol">✦</div>

        <h1>YOUR GREETING CARD</h1>

        <div class="line"></div>

        <h2>ถึง {{ $to }}</h2>

        <div class="wish">
            {{ $wish }}
        </div>

        <p class="from">
            WITH LOVE FROM {{ $from }}
        </p>

        <a href="{{ route('card.index') }}" class="back-btn">
            ✦ สร้างการ์ดใหม่
        </a>

    </div>

</div>

@endsection
