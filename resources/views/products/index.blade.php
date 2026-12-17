
@extends('layout.app')

@section('title', 'รายการสินค้า')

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

.galaxy-page {
    min-height: 100vh;
    padding: 60px 20px;
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(ellipse at 15% 20%, #443078, transparent 40%),
        radial-gradient(ellipse at 90% 80%, #34316e, transparent 40%),
        linear-gradient(135deg, #100d25, #17132f, #090d20);
}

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

.container {
    max-width: 1200px;
    margin: auto;
    position: relative;
    z-index: 2;
}

.header {
    text-align: center;
    margin-bottom: 35px;
}

.moon {
    font-size: 48px;
    display: inline-block;
    animation: float 3s infinite ease-in-out;
    filter: drop-shadow(0 0 15px #c4b5fd);
}

@keyframes float {
    50% { transform: translateY(-10px); }
}

.header h1 {
    font-size: 32px;
    font-weight: 500;
    letter-spacing: 2px;

    background: linear-gradient(
        90deg, #f5d0fe, #c4b5fd, #a5f3fc
    );

    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin: 10px 0;
}

.header p {
    color: #c4b5fd;
    font-size: 14px;
}

.line {
    width: 100px;
    height: 2px;
    margin: 20px auto;
    background: linear-gradient(90deg, transparent, #e9d5ff, transparent);
    box-shadow: 0 0 12px #c4b5fd;
}

/* ปุ่มเพิ่มสินค้า */
.add-btn {
    display: inline-block;
    padding: 12px 24px;
    margin-bottom: 25px;
    text-decoration: none;
    color: white;
    border-radius: 12px;

    background: linear-gradient(100deg, #8b5cf6, #c084fc);
    box-shadow: 0 0 20px rgba(192,132,252,.3);
    transition: .3s;
}

.add-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 30px #c084fc;
}

/* กล่องตาราง */
.table-card {
    padding: 20px;
    background: rgba(30,24,63,.78);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(221,190,255,.3);
    border-radius: 22px;
    box-shadow: 0 0 40px rgba(139,92,246,.15);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

thead {
    background: rgba(139,92,246,.2);
}

th {
    color: #e9d5ff;
    padding: 18px 14px;
    font-weight: 500;
    border-bottom: 1px solid rgba(196,181,253,.3);
}

td {
    padding: 15px 14px;
    text-align: center;
    color: #e2dff5;
    border-bottom: 1px solid rgba(196,181,253,.12);
    font-size: 14px;
}

tbody tr {
    transition: .3s;
}

tbody tr:hover {
    background: rgba(196,181,253,.1);
}

/* รูปสินค้า */
.product-img {
    width: 85px;
    height: 85px;
    object-fit: cover;
    border-radius: 14px;
    border: 2px solid rgba(196,181,253,.6);
    box-shadow: 0 0 15px rgba(192,132,252,.25);
    transition: .3s;
}

.product-img:hover {
    transform: scale(1.12);
    box-shadow: 0 0 25px #c084fc;
}

.no-image {
    color: #a5a0c9;
    font-size: 12px;
}

/* ปุ่มจัดการ */
.action {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 9px;
    text-decoration: none;
    color: white;
    font-size: 12px;
    margin: 3px;
    transition: .3s;
}

.edit-btn {
    background: linear-gradient(100deg, #6366f1, #818cf8);
    box-shadow: 0 0 12px rgba(129,140,248,.2);
}

.delete-btn {
    background: linear-gradient(100deg, #db2777, #f472b6);
    box-shadow: 0 0 12px rgba(244,114,182,.2);
}

.action:hover {
    transform: translateY(-3px);
    filter: brightness(1.2);
}

.empty {
    padding: 40px;
    text-align: center;
    color: #c4b5fd;
}

.footer {
    text-align: center;
    margin-top: 30px;
    color: #a5a0c9;
    font-size: 11px;
    letter-spacing: 2px;
}

@media(max-width: 600px) {
    .header h1 {
        font-size: 24px;
    }

    .table-card {
        padding: 12px;
    }
}
</style>

<div class="galaxy">

    <div class="stars"></div>

    <span class="star one">✦</span>
    <span class="star two">✧</span>
    <span class="star three">✦</span>
    <span class="star four">✧</span>

    <div class="container">

        <div class="header">
            <div class="moon">🌙</div>

            <h1>OUR PRODUCTS</h1>

            <p>✧ Discover something magical ✧</p>

            <div class="line"></div>
        </div>

        <a href="{{ route('products.create') }}" class="add-btn">
            ✨ เพิ่มสินค้าใหม่
        </a>

        <div class="table-card">

            <table>
                <thead>
                    <tr>
                        <th>รหัส</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคา</th>
                        <th>รายละเอียด</th>
                        <th>ภาพสินค้า</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>

                            <td>{{ $product->name }}</td>

                            <td>
                                {{ number_format($product->price, 2) }} ฿
                            </td>

                            <td>
                                {{ $product->desc }}
                            </td>

                            <td>
                                @if ($product->image)
                                    <img
                                        src="{{ $product->image }}"
                                        alt="รูปสินค้า {{ $product->name }}"
                                        class="product-img"
                                    >
                                @else
                                    <span class="no-image">
                                        ไม่มีรูปภาพ
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="action edit-btn"
                                >
                                    ✏️ แก้ไข
                                </a>

                                <a
                                    href="{{ route('products.delete', $product) }}"
                                    class="action delete-btn"
                                >
                                    🗑️ ลบ
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                🌙 ยังไม่มีสินค้าในจักรวาลนี้ ✨
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="footer">
            MADE WITH ♡ UNDER THE STARS
        </div>

    </div>
</div>

@endsection
