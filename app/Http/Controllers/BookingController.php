<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Appointment;
use Carbon\Carbon;

class BookingController extends Controller {
    public function index() {
        $appointments = Appointment::with('customer')
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();
        return view('bookings.index', compact('appointments'));
    }

    public function store(Request $request) {
        // 1. Kiểm tra ngày không được ở quá khứ
        $inputDate = Carbon::parse($request->date);
        if ($inputDate->isPast() && !$inputDate->isToday()) {
            return back()->with('error', 'Lỗi: Không được đặt lịch cho ngày đã qua!');
        }

        // 2. Kiểm tra trùng giờ trong cùng 1 ngày
        $exists = Appointment::where('appointment_date', $request->date)
                            ->where('appointment_time', $request->time)
                            ->where('status', 'booked')
                            ->exists();
        if ($exists) {
            return back()->with('error', 'Lỗi: Giờ này đã có người đặt rồi!');
        }

        // 3. Lưu dữ liệu
        $customer = Customer::create(['name' => $request->name]);
        Appointment::create([
            'customer_id' => $customer->id,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Đặt lịch thành công!');
    }

    public function cancel($id) {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Đã hủy lịch hẹn thành công.');
    }
}