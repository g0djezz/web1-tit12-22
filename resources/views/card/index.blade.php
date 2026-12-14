
@extends('layout.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')

<style>
    body {
        background: #111214;
        color: #e5e5e5;
        font-family: 'Segoe UI', sans-serif;
    }

    .card-container {
        max-width: 550px;
        margin: 70px auto;
        padding: 40px;
        background: #1b1c20;
        border: 1px solid #33353a;
        border-radius: 18px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.45);
    }

    .card-container h1 {
        text-align: center;
        font-size: 30px;
        letter-spacing: 2px;
        color: #eeeeee;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: #85878d;
        font-size: 14px;
        margin-bottom: 35px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #bfc0c5;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 16px;
        box-sizing: border-box;
        background: #111214;
        border: 1px solid #383a40;
        border-radius: 9px;
        color: #eeeeee;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #999da8;
        box-shadow: 0 0 10px rgba(180,180,190,0.12);
    }

    .form-group input::placeholder {
        color: #65676d;
    }

    .submit-btn {
        width: 100%;
        padding: 15px;
        margin-top: 10px;
        border: none;
        border-radius: 9px;
        background: linear-gradient(135deg, #777b85, #c2c4ca);
        color: #111214;
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background: #eeeeee;
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(200,200,200,0.15);
    }

    .divider {
        width: 50px;
        height: 3px;
        background: #777b85;
        margin: 20px auto;
        border-radius: 5px;
    }
</style>

<div class="card-container">

    <h1>CREATE YOUR CARD</h1>
    <div class="divider"></div>
    <p class="subtitle">สร้างข้อความดี ๆ ผ่านการ์ดอวยพรในแบบของคุณ</p>

    <form action="{{ route('card.index') }}" method="get">

        <div class="form-group">
            <label>ส่งถึง (TO)</label>
            <input type="text" name="to" placeholder="ชื่อผู้รับ..." required>
        </div>

        <div class="form-group">
            <label>จาก (FROM)</label>
            <input type="text" name="from" placeholder="ชื่อผู้ส่ง..." required>
        </div>

        <div class="form-group">
            <label>คำอวยพร (YOUR WISH)</label>
            <input type="text" name="wish" placeholder="เขียนคำอวยพรของคุณ..." required>
        </div>

        <button type="submit" class="submit-btn">
            CREATE CARD ✦
        </button>

    </form>

</div>

@endsection
