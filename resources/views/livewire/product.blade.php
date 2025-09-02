<div>
    <div class="content-header">คลังสินค้า</div>
    <div class="content-body">
        <button class="btn-info" wire:click="openModal">
            <i class="fa fa-plus mr-2"></i>
            เพิ่มสินค้า
        </button>

        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th class="text-left" width="200px">ชื่อ</th>
                    <th class="text-left">ราคา</th>
                    <th class="text-left" width="80px">จำนวนสินค้า</th>
                    <th width="130px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($listProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->cost }}</td>
                        <td>{{ $product->unit }}</td>
                        <td class="text-center">
                            <button class="btn-edit" wire:click="openModalEdit({{ $product->id }})">
                                <i class="fa fa-pencil mr-2"></i>
                            </button>
                            <button class="btn-delete" wire:click="openModalDelete({{ $product->id }})">
                                <i class="fa fa-times mr-2"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6">
                <div class="text-xl font-bold mb-4">สินค้า</div>

                @if (isset($error))
                    <div class="alert alert-danger text-red-600 bg-red-100 p-3 rounded mb-3">
                        {{ $error }}
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium">ชื่อ</label>
                    <input type="text" class="form-control mt-1 w-full border rounded px-3 py-2" wire:model="name">
                </div>

                <div class="mt-3">
                    <label class="block text-sm font-medium">ราคา</label>
                    <input type="text" class="form-control mt-1 w-full border rounded px-3 py-2" wire:model="cost">
                </div>

                <div class="mt-3">
                    <label class="block text-sm font-medium">หน่วย</label>
                    <input type="text" class="form-control mt-1 w-full border rounded px-3 py-2" wire:model="unit">
                </div>

                <div class="mt-6 text-center flex justify-center gap-4">
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded" wire:click="save">
                        <i class="fa fa-check mr-1"></i> บันทึก
                    </button>
                    <button class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded" wire:click="closeModal">
                        <i class="fa fa-times mr-1"></i> ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    @endif


    @if ($showModalDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6">
                <div class="text-xl font-bold text-red-600 mb-4">ยืนยันการลบ</div>

                <p class="text-gray-700 mb-6">
                    คุณต้องการลบสินค้านี้หรือไม่?
                </p>

                <div class="flex justify-center gap-4">
                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" wire:click="delete">
                        <i class="fa fa-check mr-1"></i> ยืนยัน
                    </button>

                    <button class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded"
                        wire:click="closeModalDelete">
                        <i class="fa fa-times mr-1"></i> ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>