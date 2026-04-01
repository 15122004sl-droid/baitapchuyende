<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đặt Lịch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .title-custom { color: #007bff; font-weight: bold; text-align: center; margin-bottom: 30px; }
        .table thead { background-color: #212529; color: white; }
        .btn-add { background-color: #198754; color: white; font-weight: bold; }
    </style>
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm">
        <h2 class="title-custom text-uppercase">Hệ Thống Đặt Lịch Hẹn</h2>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

        <form action="{{ route('bookings.store') }}" method="POST" class="row g-2 mb-4">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Tên khách hàng" required></div>
            <div class="col-md-3"><input type="date" name="date" class="form-control" required></div>
            <div class="col-md-3">
                <select name="time" class="form-select" required>
                    <option value="">Chọn giờ...</option>
                    <option value="08:00:00">08:00 AM</option>
                    <option value="09:00:00">09:00 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="14:00:00">02:00 PM</option>
                    <option value="15:00:00">03:00 PM</option>
                </select>
            </div>
            <div class="col-md-3"><button type="submit" class="btn btn-add w-100 text-uppercase">Xác nhận Đặt</button></div>
        </form>

        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>Khách Hàng</th>
                    <th>Ngày Hẹn</th>
                    <th>Giờ Hẹn</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $item)
                <tr>
                    <td><strong>{{ $item->customer->name }}</strong></td>
                    <td>{{ $item->appointment_date }}</td>
                    <td>{{ $item->appointment_time }}</td>
                    <td>
                        @if($item->status == 'booked')
                            <span class="badge bg-success">Đã xác nhận</span>
                        @else
                            <span class="badge bg-secondary">Đã hủy</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status == 'booked')
                        <form action="{{ route('bookings.cancel', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hủy lịch này?')">Hủy Lịch</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
