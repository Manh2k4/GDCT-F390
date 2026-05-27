<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Unit;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['unit', 'role'])
            ->latest()
            ->when($request->search, function ($q) use ($request) {
                $q->search($request->search);
            })
            ->paginate(15);

        return view('canbo.users.index', compact('users'));
    }

    public function create()
    {
        // Lấy danh sách Role
        $roles = Role::all();

        // Lấy danh sách đơn vị và dựng cây phân cấp
        $allUnits = Unit::orderBy('unit_name')->get();
        $units = $this->buildUnitTree($allUnits);

        return view('canbo.users.create_edit', compact('roles', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'    => 'required|string|unique:users,username|max:50',
            'password'    => 'required|string|min:6|confirmed',
            'full_name'   => 'required|string|max:255',
            'military_id' => 'required|string|unique:users,military_id',
            'unit_id'     => 'required|exists:units,id',
            'role_id'     => 'required|exists:roles,id',
            'status'      => 'required|in:ACTIVE,INACTIVE',
        ], [
            'username.unique' => 'Tên tài khoản này đã tồn tại trong hệ thống.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $roleToAssign = Role::find($request->role_id);
        if ($roleToAssign->role_name === 'ADMIN' && !auth()->user()->isAdmin()) {
            return back()->with('error', 'Bạn không có quyền tạo tài khoản Admin hệ thống.');
        }

        try {
            User::create([
                'username'    => $request->username,
                'password'    => Hash::make($request->password),
                'full_name'   => $request->full_name,
                'military_id' => $request->military_id,
                'unit_id'     => $request->unit_id,
                'role_id'     => $request->role_id,
                'status'      => $request->status,
            ]);

            return redirect()->route('canbo.users.index')->with('success', 'Thêm mới quân nhân thành công!');
        } catch (\Exception $e) {
            Log::error("Lỗi thêm User: " . $e->getMessage());
            return back()->withInput()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $allUnits = Unit::orderBy('unit_name')->get();
        $units = $this->buildUnitTree($allUnits);

        return view('canbo.users.create_edit', compact('user', 'roles', 'units'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'    => 'required|string|max:50|unique:users,username,' . $user->id,
            'full_name'   => 'required|string|max:255',
            'military_id' => 'required|string|unique:users,military_id,' . $user->id,
            'unit_id'     => 'required|exists:units,id',
            'role_id'     => 'required|exists:roles,id',
            'status'      => 'required|in:ACTIVE,INACTIVE',
            'password'    => 'nullable|string|min:6|confirmed', // Mật khẩu không bắt buộc khi sửa
        ], [
            'username.unique' => 'Tên tài khoản này đã tồn tại.',
            'military_id.unique' => 'Số hiệu quân nhân này đã tồn tại.',
        ]);

        try {
            $data = [
                'username'    => $request->username,
                'full_name'   => $request->full_name,
                'military_id' => $request->military_id,
                'unit_id'     => $request->unit_id,
                'role_id'     => $request->role_id,
                'status'      => $request->status,
            ];

            // Chỉ cập nhật mật khẩu nếu người dùng có nhập
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('canbo.users.index')->with('success', 'Cập nhật hồ sơ quân nhân thành công!');
        } catch (\Exception $e) {
            Log::error("Lỗi cập nhật User: " . $e->getMessage());
            return back()->withInput()->with('error', 'Có lỗi xảy ra khi cập nhật.');
        }
    }

    public function destroy(User $user)
    {
        try {
            // Ngăn chặn việc tự xóa chính mình
            if ($user->id === \Illuminate\Support\Facades\Auth::id()) {
                return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình!');
            }

            $user->delete();
            return redirect()->route('canbo.users.index')->with('success', 'Đã xóa tài khoản quân nhân thành công.');
        } catch (\Exception $e) {
            return back()->with('error', 'Không thể xóa tài khoản này do có dữ liệu liên quan.');
        }
    }

    // Hàm bổ trợ đệ quy đơn vị (Đảm bảo có hàm này trong controller)
    private function buildUnitTree($units, $parentId = null, $char = '', &$result = [])
    {
        foreach ($units as $key => $item) {
            if ($item->parent_id == $parentId) {
                $item->unit_name_show = $char . $item->unit_name;
                $result[] = $item;
                unset($units[$key]);
                $this->buildUnitTree($units, $item->id, $char . '-- ', $result);
            }
        }
        return $result;
    }

    public function unitIndex()
    {
        // Lấy các đơn vị gốc (cấp cao nhất) kèm theo các cấp con đệ quy
        $units = Unit::with('children')->whereNull('parent_id')->orderBy('unit_name')->get();
        return view('canbo.units.index', compact('units'));
    }

    public function unitCreate()
    {
        $allUnits = Unit::all();
        $parentUnits = $this->buildUnitTree($allUnits); // Dùng hàm buildUnitTree đã viết ở phần trước
        return view('canbo.units.create_edit', compact('parentUnits'));
    }

    public function unitStore(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:units,id',
        ]);

        // Tính toán level: Nếu không có cha thì level = 1, có cha thì = level cha + 1
        $level = 1;
        if ($request->parent_id) {
            $parent = Unit::find($request->parent_id);
            $level = $parent->level + 1;
        }

        Unit::create([
            'unit_name' => $request->unit_name,
            'parent_id' => $request->parent_id,
            'level'     => $level
        ]);

        return redirect()->route('canbo.units.index')->with('success', 'Thêm đơn vị mới thành công!');
    }

    public function unitEdit(Unit $unit)
    {
        $allUnits = Unit::where('id', '!=', $unit->id)->get();
        $parentUnits = $this->buildUnitTree($allUnits);
        return view('canbo.units.create_edit', compact('unit', 'parentUnits'));
    }

    public function unitUpdate(Request $request, Unit $unit)
    {
        $request->validate([
            'unit_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:units,id',
        ]);

        if ($request->parent_id == $unit->id) {
            return back()->with('error', 'Đơn vị không thể chọn chính nó làm cấp trên!');
        }

        $level = 1;
        if ($request->parent_id) {
            $parent = Unit::find($request->parent_id);
            $level = $parent->level + 1;
        }

        $unit->update([
            'unit_name' => $request->unit_name,
            'parent_id' => $request->parent_id,
            'level'     => $level
        ]);

        return redirect()->route('canbo.units.index')->with('success', 'Cập nhật đơn vị thành công!');
    }

    public function unitDestroy(Unit $unit)
    {
        // Ràng buộc: Không xóa nếu có đơn vị con hoặc có quân nhân thuộc đơn vị này
        if ($unit->children()->exists()) {
            return back()->with('error', 'Không thể xóa vì đơn vị này có các đơn vị cấp dưới!');
        }
        if ($unit->users()->exists()) {
            return back()->with('error', 'Không thể xóa vì có quân nhân đang thuộc đơn vị này!');
        }

        $unit->delete();
        return redirect()->route('canbo.units.index')->with('success', 'Xóa đơn vị thành công!');
    }
}
