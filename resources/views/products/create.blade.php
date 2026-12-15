@extends('layout.app')

@section('title', 'เพิ่มสินค้าใหม่')

@section('content')
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label for="name">ชื่อสินค้า</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>

        <br>

        <label for="price">ราคา</label>
        <input type="number" name="price" id="price" min="0" step="0.01" value="{{ old('price') }}" required>

        <br>

        <label for="desc">รายละเอียด</label>
        <textarea name="desc" id="desc" cols="30" rows="10">{{ old('desc') }}</textarea>

        <br>

        <label for="image">ลิงก์รูปภาพ</label>
        <input
            type="url"
            name="image"
            id="image"
            value="{{ old('image') }}"
            placeholder="https://example.com/image.jpg"
            maxlength="2048"
        >

        <br>

        <button type="submit">บันทึก</button>

    </form>
@endsection
