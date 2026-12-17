
@extends('layout.app')

@section('title', 'Add New Product')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&family=Prompt:wght@300;400;500;600&display=swap');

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
    padding: 65px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(ellipse at 20% 20%, #443078 0%, transparent 40%),
        radial-gradient(ellipse at 80% 70%, #34316e 0%, transparent 40%),
        linear-gradient(135deg, #100d25, #17132f, #090d20);
}

/* ดาว */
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
        radial-gradient(3px 3px at 90% 90%, #f5d0fe 99%, transparent),
        radial-gradient(2px 2px at 15% 65%, white 99%, transparent),
        radial-gradient(2px 2px at 60% 85%, #ddd6fe 99%, transparent);
    background-size: 350px 350px;
    animation: twinkle 4s ease-in-out infinite alternate;
}

@keyframes twinkle {
    from { opacity: .3; }
    to { opacity: 1; }
}

/* ดาวประดับ */
.star {
    position: absolute;
    color: #fff;
    font-size: 22px;
    animation: sparkle 3s ease-in-out infinite;
}

.star.one { top: 12%; left: 12%; }
.star.two { top: 25%; right: 13%; animation-delay: 1s; }
.star.three { bottom: 15%; left: 17%; animation-delay: 2s; }
.star.four { bottom: 20%; right: 15%; animation-delay: .5s; }

@keyframes sparkle {
    0%, 100% {
        opacity: .4;
        transform: scale(.8) rotate(0deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.4) rotate(30deg);
        text-shadow: 0 0 20px #e9d5ff;
    }
}

/* กล่องฟอร์ม */
.card {
    width: 100%;
    max-width: 620px;
    padding: 42px;
    position: relative;
    z-index: 2;

    background: rgba(30, 24, 63, .75);
    backdrop-filter: blur(20px);

    border: 1px solid rgba(221, 190, 255, .3);
    border-radius: 28px;

    box-shadow:
        0 0 35px rgba(167, 139, 250, .15),
        0 0 100px rgba(139, 92, 246, .12),
        inset 0 0 30px rgba(255,255,255,.025);
}

.heading {
    text-align: center;
    margin-bottom: 35px;
}

.moon {
    font-size: 48px;
    display: inline-block;
    animation: float 3s ease-in-out infinite;
    filter: drop-shadow(0 0 15px #c4b5fd);
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.heading h1 {
    font-size: 30px;
    font-weight: 500;
    letter-spacing: 2px;
    margin: 12px 0 5px;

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
    letter-spacing: 1px;
}

.line {
    width: 85px;
    height: 2px;
    margin: 18px auto;
    background: linear-gradient(90deg, transparent, #e9d5ff, transparent);
    box-shadow: 0 0 12px #c4b5fd;
}

.form-group {
    margin-bottom: 23px;
}

.form-group label {
    display: block;
    color: #e9d5ff;
    font-size: 14px;
    margin-bottom: 10px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 15px 17px;
    color: white;
    background: rgba(12, 10, 34, .7);
    border: 1px solid rgba(196, 181, 253, .25);
    border-radius: 13px;
    outline: none;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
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

.form-group input[type="number"] {
    color-scheme: dark;
}

.error-box {
    padding: 15px 25px;
    margin-bottom: 25px;
    border-radius: 12px;
    background: rgba(244, 114, 182, .1);
    border: 1px solid #f9a8d4;
    color: #fbcfe8;
}

.submit-btn {
    width: 100%;
    padding: 16px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 14px;

    background: linear-gradient(
        100deg, #8b5cf6, #c084fc, #818cf8
    );

    color: white;
    font-family: 'Prompt', sans-serif;
    font-size: 17px;
    font-weight: 500;
    letter-spacing: 1px;

    cursor: pointer;
    transition: .3s;

    box-shadow: 0 0 25px rgba(192,132,252,.3);
}

.submit-btn:hover {
    transform: translateY(-4px);
    box-shadow:
        0 0 20px #c084fc,
        0 0 45px rgba(192,132,252,.4);
    filter: brightness(1.15);
}

.submit-btn:active {
    transform: scale(.98);
}

.footer {
    text-align: center;
    margin-top: 25px;
    color: #a5a0c9;
    font-size: 11px;
    letter-spacing: 2px;
}

@media(max-width: 600px) {
    .card {
        padding: 28px 20px;
    }

    .heading h1 {
        font-size: 24px;
    }

    .star {
        font-size: 15px;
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

            <h1>CREATE YOUR PRODUCT</h1>

            <p>✧ A little magic in every product ✧</p>

            <div class="line"></div>
        </div>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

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
                    value="{{ old('name') }}"
                    placeholder="ตั้งชื่อสินค้าให้น่าจดจำ..."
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
                    value="{{ old('price') }}"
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
                    placeholder="เขียนรายละเอียดสินค้าของคุณ..."
                >{{ old('desc') }}</textarea>
            </div>

            <div class="form-group">
                <label for="image">✧ ลิงก์รูปภาพ</label>
                <input
                    type="url"
                    name="image"
                    id="image"
                    value="{{ old('image') }}"
                    placeholder="https://example.com/image.jpg"
                    maxlength="2048"
                >
            </div>

            <button type="submit" class="submit-btn">
                ✨ บันทึกสินค้า ✨
            </button>

            <div class="footer">
                MADE WITH ♡ UNDER THE STARS
            </div>

        </form>
    </div>
</div>

@endsection
