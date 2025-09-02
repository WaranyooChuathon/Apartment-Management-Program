<div>
    <div class="content-header">
        <div class="flex justify-between">
            <div>ห้องพัก</div>
            <div>ทั้งหมด <strong>{{ $rooms->count() }}</strong> ห้อง</div>
        </div>
    </div>
    <div class="content-body">
        <button class="btn-info" wire:click="openModal">
            <i class="fa-solid fa-plus mr-2"></i>
            เพิ่มห้องพัก
        </button>

        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th class="text-left">ห้องพัก</th>
                    <th class="text-right" width="150px">ค่าเช่าต่อวัน</th>
                    <th class="text-right" width="150px">ค่าเช่าต่อเดือน</th>
                    <th width="130px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rooms as $room)
                    <tr>
                        <td class="text-left">{{ $room->name }}</td>
                        <td class="text-right">{{ number_format($room->price_per_day) }}</td>
                        <td class="text-right">{{ number_format($room->price_per_month) }}</td>
                        <td class="text-center">
                            <button class="btn-edit" wire:click="openModalEdit({{ $room->id }})">
                                <i class="fa fa-pencil mr-2"></i>
                            </button>
                            <button class="btn-delete" wire:click="openModalDelete({{ $room->id }})">
                                <i class="fa fa-times mr-2"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">ข้อมูลทั้งหมด {{ $totalPages }} หน้า</div>
        <div class="flex justify-center">
            <!-- หน้าแรก -->
            <!-- หน้าแรก -->
            @if ($currentPage > 1)
                <button class="bg-blue-900 text-white px-4 py-1 rounded mr-1" wire:click="setPage(1)">
                    <i class="fa fa-angle-left mr-2"></i>
                    หน้าแรก
                </button>
            @else
                <button class="bg-blue-600 text-white px-4 py-1 rounded mr-1" disabled>
                    <i class="fa fa-angle-left mr-2"></i>
                    หน้าแรก
                </button>
            @endif

            <!-- หน้าอื่นๆ -->
            @for ($i = 2; $i < $totalPages; $i++)
                @if ($i == $currentPage)
                    <button class="bg-blue-600 text-white px-4 py-1 rounded mr-1" disabled>{{ $i }}</button>
                @else
                    <button class="bg-blue-900 text-white px-4 py-1 rounded mr-1"
                        wire:click="setPage({{ $i }})">{{ $i }}</button>
                @endif
            @endfor

            <!-- หน้าสุดท้าย -->
            @if ($currentPage < $totalPages)
                <button class="bg-blue-900 text-white px-4 py-1 rounded mr-1"
                    wire:click="setPage({{ $totalPages }})">
                    <i class="fa fa-angle-right mr-2"></i>
                    หน้าสุดท้าย
                </button>
            @else
                <button class="bg-blue-600 text-white px-4 py-1 rounded mr-1" disabled>
                    <i class="fa fa-angle-right mr-2"></i>
                    หน้าสุดท้าย
                </button>
            @endif
        </div>
    </div>

@if ($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl p-6">
            <div class="text-2xl font-bold mb-4">สร้างห้องพักแบบจำนวนมากในครั้งเดียว</div>

            @if ($errors->any())
                <div class="alert-danger mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>จากหมายเลข</label>
                    <input type="text" class="form-control" wire:model="from_number">
                </div>
                <div>
                    <label>ถึงหมายเลข</label>
                    <input type="text" class="form-control" wire:model="to_number">
                </div>
                <div>
                    <label>ค่าเช่าต่อวัน</label>
                    <input type="text" class="form-control" wire:model="price_per_day">
                </div>
                <div>
                    <label>ค่าเช่าต่อเดือน</label>
                    <input type="text" class="form-control" wire:model="price_per_month">
                </div>
            </div>

            <div class="mt-6 text-center">
                <button class="btn-success mr-2" wire:click="createRoom">
                    <i class="fa-solid fa-check mr-2"></i> สร้างห้องพัก
                </button>
                <button class="btn-danger" wire:click="$set('showModal', false)">
                    <i class="fa-solid fa-times mr-2"></i> ยกเลิก
                </button>
            </div>
        </div>
    </div>
@endif


@if ($showModalEdit)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6">
            <div class="text-2xl font-bold mb-4">แก้ไขห้องพัก</div>

            <div class="mb-3">
                <label>ห้องพัก</label>
                <input type="text" class="form-control" wire:model="name">
            </div>

            <div class="mb-3">
                <label>ราคาเช่าต่อวัน</label>
                <input type="number" class="form-control" wire:model="price_day">
            </div>

            <div class="mb-3">
                <label>ราคาเช่าต่อเดือน</label>
                <input type="number" class="form-control" wire:model="price_month">
            </div>

            <div class="mt-5 text-center">
                <button class="btn-success mr-2" wire:click="updateRoom">
                    <i class="fa-solid fa-check mr-2"></i> บันทึก
                </button>
                <button class="btn-danger" wire:click="$set('showModalEdit', false)">
                    <i class="fa-solid fa-times mr-2"></i> ยกเลิก
                </button>
            </div>
        </div>
    </div>
@endif


@if ($showModalDelete)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 text-center">
            <div><i class="fa-solid fa-triangle-exclamation text-red-500 text-5xl"></i></div>
            <div class="text-2xl font-bold mt-3">ลบห้องพัก</div>
            <div class="text-xl mt-2">คุณต้องการลบห้องพัก <strong>{{ $nameForDelete }}</strong> หรือไม่?</div>

            <div class="mt-6">
                <button class="btn-danger mr-2" wire:click="deleteRoom">
                    <i class="fa-solid fa-check mr-1"></i> ยืนยัน
                </button>
                <button class="btn-gray" wire:click="$set('showModalDelete', false)">
                    <i class="fa-solid fa-xmark mr-1"></i> ยกเลิก
                </button>
            </div>
        </div>
    </div>
@endif












<div x-data="{ open: false }">
    <button @click="open = !open">สลับ</button>
    <span x-show="open">Hello Alpine!</span>
</div>

</div>