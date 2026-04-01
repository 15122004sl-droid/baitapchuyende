<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý kho sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-title { color: #007bff; font-weight: bold; text-transform: uppercase; }
        .table thead { background-color: #212529; color: white; }
        .btn-add { background-color: #198754; color: white; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h2 class="text-center header-title mb-4">QUẢN LÝ KHO SẢN PHẨM</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="row g-2 mb-4">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Tên SP" required></div>
            <div class="col-md-2"><input type="number" name="price" class="form-control" placeholder="Giá" required></div>
            <div class="col-md-2"><input type="number" name="quantity" class="form-control" placeholder="Số lượng" required></div>
            <div class="col-md-3"><input type="text" name="category" class="form-control" placeholder="Danh mục"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-add w-100">THÊM MỚI</button></div>
        </form>

        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Loại</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>#{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ number_format($product->price) }}đ</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ $product->category }}</td>
                    <td>
                        @if($product->quantity <= 5)
                            <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                        @else
                            <span class="badge bg-success text-white">Còn hàng</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>