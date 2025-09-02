<div>
    <div class="content-header">ใบเสร็จรับเงิน</div>
    <div class="content-body">
        <button class="btn-info mr-1" wire:click="openModal">
            <i class="fa fa-plus mr-2"></i>
            เพิ่มรายการ
        </button>
        <button class="btn-info">
            <i class="fa fa-print mr-2"></i>
            พิมพ์ใบแจ้งค่าเช่าทุกห้อง
        </button>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th class="text-left">ห้อง</th>
                    <th class="text-left">ผู้เช่า</th>
                    <th class="text-left">เบอร์โทร</th>
                    <th class="text-left">วันที่</th>
                    <th class="text-right">ยอดเงิน</th>
                    <th class="text-center">สถานะ</th>
                    <th class="text-left">หมายเหตุ</th>
                    <th width="230px">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($billings as $billing)
                    <tr>
                        <td class="text-left">{{ $billing->room->name }}</td>
                        <td>{{ $billing->getCustomer()->name }}</td>
                        <td>{{ $billing->getCustomer()->phone }}</td>
                        <td>{{ date('d/m/Y', strtotime($billing->created_at)) }}</td>
                        <td class="text-right">{{ number_format($billing->sumAmount()) }}</td>
                        <td class="text-center">
                            @if ($billing->status == 'paid')
                                <span class="text-green-500">
                                    <i class="fa fa-check mr-1"></i>
                                    {{ $billing->getStatusName() }}
                                </span>
                            @else
                                <span class="text-red-500">
                                    <i class="fa fa-times mr-1"></i>
                                    {{ $billing->getStatusName() }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $billing->remark }}</td>
                        <td>
                            <button class="btn-edit" wire:click="openModalGetMoney({{ $billing->id }})">
                                <i class="fa fa-dollar-sign mr-2"></i>
                            </button>
                            <button class="btn-edit" wire:click="printBilling({{ $billing->id }})">
                                <i class="fa fa-file-alt mr-2"></i>
                            </button>
                            <button class="btn-edit" wire:click="openModalEdit({{ $billing->id }})">
                                <i class="fa fa-pencil mr-2"></i>
                            </button>
                            <button class="btn-delete"
                                wire:click="openModalDelete({{ $billing->id }}, '{{ $billing->getCustomer()->name }}')">
                                <i class="fa fa-times mr-2"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Background -->
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
            <!-- Modal Container -->
            <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl p-6 relative">
                <h2 class="text-xl font-bold mb-4">รายการบิล</h2>

                <!-- Modal Content -->
                <div class="flex gap-2 justify-between">
                    <div class="w-1/3">
                        <label class="block mb-1">ห้อง</label>
                        @if ($id != null)
                            <input type="text" class="form-control bg-gray-200 w-full" value="{{ $roomNameForEdit }}" readonly />
                        @else
                            <select class="form-control w-full" wire:model="roomId" wire:change="selectedRoom()">
                                @foreach ($rooms as $room)
                                    <option value="{{ $room['id'] }}">{{ $room['name'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="w-1/3">
                        <label class="block mb-1">วันที่</label>
                        <input type="date" class="form-control w-full" wire:model="createdAt" />
                    </div>
                    <div class="w-1/3">
                        <label class="block mb-1">สถานะบิล</label>
                        <select class="form-control w-full" wire:model="status">
                            @foreach ($listStatus as $status)
                                <option value="{{ $status['status'] }}">{{ $status['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-2 mt-3">
                    <div class="w-1/3">
                        <label class="block mb-1">ผู้เช่า</label>
                        <input type="text" class="form-control bg-gray-200 w-full" wire:model="customerName" readonly />
                    </div>
                    <div class="w-1/3">
                        <label class="block mb-1">เบอร์โทร</label>
                        <input type="text" class="form-control bg-gray-200 w-full" wire:model="customerPhone" readonly />
                    </div>
                </div>

                <div class="mt-3">
                    <label class="block mb-1">หมายเหตุ</label>
                    <input type="text" class="form-control w-full" wire:model="remark" />
                </div>

                <!-- ตารางรายการ -->
                <table class="table-auto w-full mt-3 border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="text-left p-2" width="300px">รายการ</th>
                            <th class="text-right p-2">ยอดเงิน</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([
                            ['label' => 'ค่าเช่าห้อง', 'model' => 'amountRent'],
                            ['label' => 'ค่าอินเตอร์เน็ต', 'model' => 'amountInternet'],
                            ['label' => 'ค่าฟิตเนส', 'model' => 'amountFitness'],
                            ['label' => 'ค่าซักรีด', 'model' => 'amountWash'],
                            ['label' => 'ค่าเก็บขยะ', 'model' => 'amountBin'],
                            ['label' => 'ค่าอื่นๆ', 'model' => 'amountEtc'],
                        ] as $item)
                            <tr>
                                <td class="p-2 text-left">{{ $item['label'] }}</td>
                                <td class="p-2 text-right">
                                    <input type="number"
                                        class="form-control text-right w-full"
                                        wire:model="{{ $item['model'] }}"
                                        wire:change="computeSumAmount()" />
                                </td>
                            </tr>
                        @endforeach

                        <!-- ค่าน้ำ -->
                        <tr>
                            <td class="p-2 text-left">
                                <div class="flex gap-2">
                                    <div class="w-1/3">ค่าน้ำ</div>
                                    <div class="w-1/3">
                                        <input type="number" class="form-control text-right w-full"
                                            wire:model="waterUnit" wire:change="computeSumAmount()" />
                                    </div>
                                    <div class="w-1/3">หน่วย</div>
                                </div>
                            </td>
                            <td class="p-2 text-right">
                                <input type="number" class="form-control text-right w-full"
                                    wire:model="amountWater" wire:change="computeSumAmount()" />
                            </td>
                        </tr>

                        <!-- ค่าไฟฟ้า -->
                        <tr>
                            <td class="p-2 text-left">
                                <div class="flex gap-2">
                                    <div class="w-1/3">ค่าไฟฟ้า</div>
                                    <div class="w-1/3">
                                        <input type="number" class="form-control text-right w-full"
                                            wire:model="electricUnit" wire:change="computeSumAmount()" />
                                    </div>
                                    <div class="w-1/3">หน่วย</div>
                                </div>
                            </td>
                            <td class="p-2 text-right">
                                <input type="number" class="form-control text-right w-full"
                                    wire:model="amountElectric" wire:change="computeSumAmount()" />
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-3 text-center font-bold text-lg">
                    รวมค่าใช้จ่าย : {{ number_format($sumAmount) }} บาท
                </div>

                <div class="mt-4 text-center">
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded mr-2" wire:click="save">
                        <i class="fa fa-check mr-1"></i> บันทึก
                    </button>
                    <button class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded" wire:click="closeModal">
                        <i class="fa fa-times mr-1"></i> ยกเลิก
                    </button>
                </div>

                <!-- ปิด modal -->
                <button wire:click="closeModal"
                    class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">&times;</button>
            </div>
        </div>
    @endif


    @if ($showModalDelete)
        <div class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
                <h2 class="text-xl font-bold mb-4">ยืนยันการลบ</h2>
                <p class="mb-6 text-gray-700">คุณต้องการลบรายการห้อง {{ $roomForDelete }} หรือไม่?</p>

                <div class="flex justify-end space-x-2">
                    <button
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded"
                        wire:click="closeModalDelete()">
                        ยกเลิก
                    </button>
                    <button
                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded"
                        wire:click="deleteBilling()">
                        ยืนยัน
                    </button>
                </div>
            </div>
        </div>
    @endif


    <x-modal title="รับเงิน" wire:model="showModalGetMoney">
        <div class="flex gap-2 justify-between">
            <div class="w-1/2">
                <span class="font-bold">ห้อง</span>
                <span class="text-blue-500 ps-3 font-bold text-xl">
                    {{ $roomNameForGetMoney }}
                </span>
            </div>
            <div class="w-1/2 text-right">
                <a class="ms-3 bg-green-500 text-white px-5 py-2 rounded-lg shadow-md hover:bg-green-600"
                    href="print-invoice/{{ $id }}" target="_blank">
                    <i class="fa fa-print mr-2"></i>
                    พิมพ์ใบเสร็จรับเงิน
                </a>
            </div>
        </div>

        <div class="mt-3">ผู้เช่า : {{ $customerNameForGetMoney }}</div>
        <div class="mt-3">วันที่ชำระ</div>
        <input type="date" class="form-control" wire:model="payedDateForGetMoney" />

        <div class="mt-3">ยอดรวมค่าใช้จ่าย :
            <span class="font-bold">{{ number_format($sumAmountForGetMoney) }}</span>
            บาท
        </div>

        <div class="flex gap-2 mt-3">
            <div class="w-1/2">
                <div>ค่าปรับ</div>
                <input type="number" class="form-control" wire:model="moneyAdded"
                    wire:blur="handleChangeAmountForGetMoney()" />
            </div>
            <div class="w-1/2">
                <div>ยอดรับเงิน</div>
                <input type="number" class="form-control" wire:model="amountForGetMoney" />
            </div>
        </div>

        <div class="mt-3">หมายเหตุ</div>
        <input type="text" class="form-control" wire:model="remarkForGetMoney" />

        <div class="text-center mt-5">
            <button class="btn-success" wire:click="saveGetMoney()">
                <i class="fa fa-check mr-2"></i>
                บันทึก
            </button>
            <button class="btn-danger" wire:click="closeModalGetMoney()">
                <i class="fa fa-times mr-2"></i>
                ยกเลิก
            </button>
        </div>
    </x-modal>
</div>