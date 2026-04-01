<!DOCTYPE html>
<html>
<head>
    <title>Sửa Sản Phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container mt-5">
    <div class="card p-4 shadow mx-auto" style="max-width: 500px;">
        <h4 class="text-center mb-4">CẬP NHẬT SẢN PHẨM</h4>
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3"><label>Tên sản phẩm</label><input type="text" name="name" class="form-control" value="{{ $product->name }}" required></div>
            <div class="mb-3"><label>Giá</label><input type="number" name="price" class="form-control" value="{{ $product->price }}" required></div>
            <div class="mb-3"><label>Số lượng</label><input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required></div>
            <div class="mb-3"><label>Danh mục</label><input type="text" name="category" class="form-control" value="{{ $product->category }}"></div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-success">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</body>
</html>