@extends('layout.app')

@section('title', 'รายการสินค้า')

@section('content')
    <table class="product-table">
        <thead>
            <tr>
                <th class="product-id">รหัส</th>
                <th class="product-name">ชื่อ</th>
                <th class="product-price">ราคา</th>
                <th class="product-description">รายละเอียด</th>
                <th class="product-image">ภาพ</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->desc }}</td>
                    <td>
                        @if ($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}">
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty-products" colspan="5">ยังไม่มีสินค้า</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
