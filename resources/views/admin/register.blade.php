@extends('admin.layouts.guest')

@section('title', 'إنشاء حساب من لوحة الإدارة')

@section('content')
<form action="{{ route('admin.register') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">الاسم</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="الاسم الكامل">
    </div>
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="example@email.com">
    </div>
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">كلمة المرور</label>
        <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="••••••••">
    </div>
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="••••••••">
    </div>
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">نوع الحساب</label>
        <select name="role" id="admin_role" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]">
            <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>عميل</option>
            <option value="store_owner" {{ old('role') == 'store_owner' ? 'selected' : '' }}>صاحب متجر</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مسؤول موظف</option>
            <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>مسؤول كامل</option>
        </select>
    </div>
    <div id="store_name_block" class="{{ old('role') == 'store_owner' ? '' : 'hidden' }}">
        <label class="block text-gray-700 text-sm font-medium mb-1">اسم المتجر</label>
        <input type="text" name="store_name" value="{{ old('store_name') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="اسم المتجر">
    </div>
    <button type="submit" class="w-full bg-[#2d5016] text-white py-2.5 rounded-lg font-medium hover:bg-[#234012] transition">إنشاء الحساب</button>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('admin_role').addEventListener('change', function() {
    document.getElementById('store_name_block').classList.toggle('hidden', this.value !== 'store_owner');
});
</script>
@endpush
