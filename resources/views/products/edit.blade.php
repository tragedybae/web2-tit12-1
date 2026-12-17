
@extends('layouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Prompt', sans-serif;
    background: #100d25;
    color: white;
}

.galaxy {
    min-height: 100vh;
    padding: 60px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(ellipse at 15% 20%, #443078, transparent 40%),
        radial-gradient(ellipse at 90% 80%, #34316e, transparent 40%),
        linear-gradient(135deg, #100d25, #17132f, #090d20);
}

/* ดาวระยิบระยับ */
.stars {
    position: absolute;
    inset: 0;
    pointer-events: none;

    background-image:
        radial-gradient(2px 2px at 10% 20%, white 99%, transparent),
        radial-gradient(2px 2px at 30% 80%, #e9d5ff 99%, transparent),
        radial-gradient(3px 3px at 70% 15%, white 99%, transparent),
        radial-gradient(2px 2px at 85% 40%, #c4b5fd 99%, transparent),
        radial-gradient(2px 2px at 50% 50%, white 99%, transparent),
        radial-gradient(3px 3px at 90% 90%, #f5d0fe 99%, transparent);

    background-size: 350px 350px;
    animation: twinkle 4s infinite alternate;
}

@keyframes twinkle {
    from { opacity: .3; }
    to { opacity: 1; }
}

.star {
    position: absolute;
    color: white;
    font-size: 25px;
    animation: sparkle 3s infinite;
}

.star.one { top: 10%; left: 10%; }
.star.two { top: 20%; right: 12%; animation-delay: 1s; }
.star.three { bottom: 15%; left: 15%; animation-delay: 2s; }
.star.four { bottom: 10%; right: 10%; animation-delay: .5s; }

@keyframes sparkle {
    0%, 100% {
        opacity: .4;
        transform: scale(.8);
    }
    50% {
        opacity: 1;
        transform: scale(1.4);
        text-shadow: 0 0 20px #e9d5ff;
    }
}

/* กล่องฟอร์ม */
.card {
    width: 100%;
    max-width: 620px;
    padding: 40px;

    position: relative;
    z-index: 2;

    background: rgba(30,24,63,.78);
    backdrop-filter: blur(20px);

    border: 1px solid rgba(221,190,255,.3);
    border-radius: 25px;

    box-shadow:
        0 0 35px rgba(167,139,250,.15),
        0 0 100px rgba(139,92,246,.12);
}

.heading {
    text-align: center;
    margin-bottom: 30px;
}

.moon {
    font-size: 48px;
    display: inline-block;
    filter: drop-shadow(0 0 15px #c4b5fd);
    animation: float 3s infinite ease-in-out;
}

@keyframes float {
    50% { transform: translateY(-10px); }
}

.heading h1 {
    font-size: 28px;
    font-weight: 500;
    letter-spacing: 2px;

    background: linear-gradient(
        90deg, #f5d0fe, #c4b5fd, #a5f3fc
    );

    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.heading p {
    color: #c4b5fd;
    font-size: 13px;
}

.line {
    width: 90px;
    height: 2px;
    margin: 18px auto;
    background: linear-gradient(90deg, transparent, #e9d5ff, transparent);
    box-shadow: 0 0 12px #c4b5fd;
}

/* ช่องกรอก */
.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    color: #e9d5ff;
    font-size: 14px;
    margin-bottom: 9px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 14px 16px;

    background: rgba(12,10,34,.8);
    border: 1px solid rgba(196,181,253,.3);
    border-radius: 12px;

    color: white;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
    outline: none;
    transition: .3s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #c4b5fd;
    box-shadow:
        0 0 0 3px rgba(196,181,253,.12),
        0 0 20px rgba(167,139,250,.2);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #8277a8;
}

.form-group textarea {
    resize: vertical;
}

/* ปุ่ม */
.submit-btn {
    width: 100%;
    padding: 15px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 13px;

    background: linear-gradient(
        100deg, #8b5cf6, #c084fc, #818cf8
    );

    color: white;
    font-family: 'Prompt', sans-serif;
    font-size: 16px;
    font-weight: 500;

    cursor: pointer;
    transition: .3s;

    box-shadow: 0 0 25px rgba(192,132,252,.3);
}

.submit-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 30px #c084fc;
    filter: brightness(1.15);
}

.back-btn {
    display: block;
    text-align: center;
    margin-top: 17px;
    color: #c4b5fd;
    font-size: 13px;
    text-decoration: none;
    transition: .3s;
}

.back-btn:hover {
    color: white;
    text-shadow: 0 0 10px #c084fc;
}

.error-box {
    background: rgba(244,114,182,.1);
    border: 1px solid #f9a8d4;
    color: #fbcfe8;
    padding: 15px 25px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.footer {
    text-align: center;
    color: #a5a0c9;
    font-size: 11px;
    letter-spacing: 2px;
    margin-top: 25px;
}

@media(max-width: 600px) {
    .card {
        padding: 25px 20px;
    }

    .heading h1 {
        font-size: 23px;
    }
}
</style>

<div class="galaxy">

    <div class="stars"></div>

    <span class="star one">✦</span>
    <span class="star two">✧</span>
    <span class="star three">✦</span>
    <span class="star four">✧</span>

    <div class="card">

        <div class="heading">

            <div class="moon">🌙</div>

            <h1>EDIT YOUR PRODUCT</h1>

            <p>✧ Make your product shine again ✧</p>

            <div class="line"></div>

        </div>

        <form action="{{ route('products.update', $products) }}" method="POST">

            @csrf
            @method('PUT')

            @if ($errors->any())
                <ul class="error-box" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="form-group">
                <label for="name">✧ ชื่อสินค้า</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $products->name) }}"
                    placeholder="กรอกชื่อสินค้า..."
                    required
                >
            </div>

            <div class="form-group">
                <label for="price">✧ ราคา (บาท)</label>

                <input
                    type="number"
                    name="price"
                    id="price"
                    min="0"
                    step="0.01"
                    value="{{ old('price', $products->price) }}"
                    placeholder="0.00"
                    required
                >
            </div>

            <div class="form-group">
                <label for="desc">✧ รายละเอียดสินค้า</label>

                <textarea
                    name="desc"
                    id="desc"
                    rows="5"
                    placeholder="รายละเอียดสินค้า..."
                >{{ old('desc', $products->desc) }}</textarea>
            </div>

            <div class="form-group">
                <label for="image">✧ ลิงก์ภาพสินค้า</label>

                <input
                    type="url"
                    name="image"
                    id="image"
                    value="{{ old('image', $products->image) }}"
                    placeholder="https://example.com/image.jpg"
                    maxlength="2048"
                >
            </div>

            <button type="submit" class="submit-btn">
                ✨ บันทึกการแก้ไข ✨
            </button>

            <a href="{{ route('products.index') }}" class="back-btn">
                ☾ กลับไปหน้ารายการสินค้า
            </a>

            <div class="footer">
                MADE WITH ♡ UNDER THE STARS
            </div>

        </form>

    </div>

</div>

@endsection

