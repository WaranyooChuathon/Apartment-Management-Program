<div>
    <div class="content-header">บันทึกค่าใช้จ่าย</div>

    <div class="content-body">
        <div class="flex">
            <button class="btn-info mr-2" wire:click="openModalPayLog">
                <i class="fa-solid fa-plus mr-2"></i>
                เพิ่มค่าใช้จ่าย
            </button>
            <button class="btn-info" wire:click="openModalPay">
                <i class="fa-solid fa-list mr-2"></i>
                รายการค่าใช้จ่าย
            </button>
        </div>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th class="text-left" width="100px">วันที่</th>
                    <th class="text-left" width="300px">รายการ</th>
                    <th class="text-left">หมายเหตุ</th>
                    <th class="text-right" width="100px">ยอดเงิน</th>
                    <th width="130px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payLogs as $payLog)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($payLog->pay_date)) }}</td>
                        <td>{{ $payLog->pay->name }}
                            @if ($payLog->status == 'delete')
                                <span class="badge badge-danger">*** ถูกลบ ***</span>
                            @endif
                        </td>

                        <td>{{ $payLog->remark }}</td>

                        <td class="text-right">{{ number_format($payLog->amount) }}</td>
                        <td class="text-center">
                            <button class="btn-edit" wire:click="openModalPayLogEdit({{ $payLog->id }})">
                                <i class="fa-solid fa-pencil mr-2"></i>
                            </button>

                            @if ($payLog->status == 'use')
                                <button class="btn-delete" wire:click="openModalPayLogDelete({{ $payLog->id }})">
                                    <i class="fa-solid fa-times mr-2"></i>
                                </button>
                            @endif

                            @if ($payLog->status == 'delete')
                                <button class="btn-edit" wire:click="openModalPayLogRestore({{ $payLog->id }})">
                                    <i class="fa-solid fa-chevron-left mr-2"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($showModalPayLogEdit)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-2xl p-6 rounded shadow-lg">
                <h2 class="text-xl font-bold mb-4">รายการค่าใช้จ่าย</h2>

                <div>วันที่</div>
                <input type="date" class="form-control" wire:model="payLogEditDate" />

                <div class="mt-3">รายการ</div>
                <input type="text" class="form-control bg-gray-100" wire:model="payLogEditName" readonly />

                <div class="mt-3">ยอดเงิน</div>
                <input type="number" class="form-control" wire:model="payLogEditAmount" />

                <div class="mt-3">หมายเหตุ</div>
                <input type="text" class="form-control" wire:model="payLogEditRemark" />

                <div class="mt-6 text-center">
                    <button class="btn-info mr-2" wire:click="editPayLogSave">
                        <i class="fa-solid fa-check mr-2"></i> บันทึก
                    </button>
                    <button class="btn-danger" wire:click="closeModalPayLogEdit">
                        <i class="fa-solid fa-xmark mr-2"></i> ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    @endif


    @if ($showModalPayLogDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-sm p-6 rounded shadow-lg text-center">
                <h2 class="text-xl font-bold mb-4">ยืนยันการลบ</h2>
                <p class="mb-6">คุณต้องการลบรายการ <strong>{{ $payLogEditName }}</strong> นี้หรือไม่</p>
                <button class="btn-danger mr-2" wire:click="deletePayLog">
                    <i class="fa-solid fa-check mr-2"></i> ยืนยัน
                </button>
                <button class="btn-info" wire:click="closeModalPayLogDelete">
                    <i class="fa-solid fa-xmark mr-2"></i> ยกเลิก
                </button>
            </div>
        </div>
    @endif


    @if ($showModalPayLogRestore)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-sm p-6 rounded shadow-lg text-center">
                <h2 class="text-xl font-bold mb-4">ยืนยันการกู้คืน</h2>
                <p class="mb-6">คุณต้องการกู้คืนรายการ <strong>{{ $payLogEditName }}</strong> นี้หรือไม่</p>
                <button class="btn-info mr-2" wire:click="restorePayLog">
                    <i class="fa-solid fa-check mr-2"></i> ยืนยัน
                </button>
                <button class="btn-danger" wire:click="closeModalPayLogRestore">
                    <i class="fa-solid fa-xmark mr-2"></i> ยกเลิก
                </button>
            </div>
        </div>
    @endif


    @if ($showModalPay)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-2xl p-6 rounded shadow-lg">
                <h2 class="text-xl font-bold mb-4">รายการค่าใช้จ่าย</h2>

                <div>รายการ</div>
                <input type="text" class="form-control" wire:model="payName" />

                <div class="mt-3">หมายเหตุ</div>
                <input type="text" class="form-control" wire:model="payRemark" />

                <div class="mt-6 text-center">
                    <button class="btn-info mr-2" wire:click="savePay">
                        <i class="fa-solid fa-check mr-2"></i> บันทึก
                    </button>
                    <button class="btn-danger" wire:click="closeModalPay">
                        <i class="fa-solid fa-xmark mr-2"></i> ยกเลิก
                    </button>
                </div>

                <table class="table mt-5">
                    <thead>
                        <tr>
                            <th class="text-left">รายการ</th>
                            <th class="text-left">หมายเหตุ</th>
                            <th width="130px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pays as $pay)
                            <tr>
                                <td>{{ $pay->name }}</td>
                                <td>{{ $pay->remark }}</td>
                                <td class="text-center">
                                    <button class="btn-edit" wire:click="editPay({{ $pay->id }})">
                                        <i class="fa-solid fa-pencil mr-2"></i>
                                    </button>
                                    <button class="btn-delete"
                                        wire:click="openModalPayDelete({{ $pay->id }}, '{{ $pay->name }}')">
                                        <i class="fa-solid fa-times mr-2"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif


    @if ($showModalPayDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-sm p-6 rounded shadow-lg text-center">
                <h2 class="text-xl font-bold mb-4">ยืนยันการลบ</h2>
                <p class="mb-6">คุณต้องการลบรายการ <strong>{{ $payNameForDelete }}</strong> นี้หรือไม่</p>
                <button class="btn-danger mr-2" wire:click="deletePay">
                    <i class="fa-solid fa-check mr-2"></i> ยืนยัน
                </button>
                <button class="btn-info" wire:click="closeModalPayDelete">
                    <i class="fa-solid fa-xmark mr-2"></i> ยกเลิก
                </button>
            </div>
        </div>
    @endif





    <!-- Modal แสดง/ซ่อนทั่วไป -->
    @if ($showModalPayLog)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white w-full max-w-3xl p-6 rounded shadow-lg">
                <h2 class="text-xl font-bold mb-4">บันทึกค่าใช้จ่าย</h2>

                <div>วันที่</div>
                <input type="date" class="form-control" wire:model="payLogDate" />

                <div class="mt-3">รายการ</div>
                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th class="text-left">รายการ</th>
                            <th width="100px">ยอดเงิน</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pays as $pay)
                            <tr>
                                <td>{{ $pay->name }}</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="payLogAmount.{{ $pay->id }}" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3 text-center">
                    <button class="btn-info mr-2" wire:click="savePayLog">
                        <i class="fa-solid fa-check mr-2"></i> บันทึก
                    </button>
                    <button class="btn-danger" wire:click="closeModalPayLog">
                        <i class="fa-solid fa-times mr-2"></i> ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>