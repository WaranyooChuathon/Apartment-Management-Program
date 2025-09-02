<div>
    <div class="content-header">ผู้เข้าพัก</div>
    <div class="content-body">
        <button class="btn-info" wire:click="openModal">
            <i class="fa fa-plus mr-2"></i>
            เพิ่มผู้เข้าพัก
        </button>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ชื่อ</th>
                    <th>เบอร์โทร</th>
                    <th>ห้องพัก</th>
                    <th>วันที่เข้าพัก</th>
                    <th>ประเภทการพัก</th>
                    <th>หมายเหตุ</th>
                    <th width="230px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->room->name }}</td>
                        <td>{{ date('d/m/Y', strtotime($customer->created_at)) }}</td>
                        <td>{{ $customer->stay_type == 'd' ? 'รายวัน' : 'รายเดือน' }}</td>
                        <td>{{ $customer->remark }}</td>
                        <td class="text-center">
                            <button class="btn-edit" wire:click="openModalMove({{ $customer->id }})">
                                <span class="mr-2">ย้ายห้อง</span>
                            </button>
                            <button class="btn-edit" wire:click="openModalEdit({{ $customer->id }})">
                                <i class="fa fa-pencil mr-2"></i>
                            </button>
                            <button class="btn-delete" wire:click="openModalDelete({{ $customer->id }})">
                                <i class="fa fa-times mr-2"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal ผู้เข้าพัก --}}
    <div class="modal fade @if($showModal) show d-block @endif" tabindex="-1" role="dialog"
        style="@if(!$showModal) display: none; @endif">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">ผู้เข้าพัก</h5>
                    <button type="button" class="close" wire:click="closeModal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- ฟอร์ม --}}
                    <div class="flex gap-2">
                        <div class="w-1/2">
                            <label>ชื่อ</label>
                            <input type="text" class="form-control" wire:model="name">
                        </div>
                        <div class="w-1/2">
                            <label>เบอร์โทร</label>
                            <input type="text" class="form-control" wire:model="phone">
                        </div>
                    </div>

                    <div class="flex gap-2 mt-3">
                        <div class="w-1/2">
                            <label>ห้องพัก</label>
                            <select class="form-control" wire:model="roomId">
                                <option value="">เลือกห้องพัก</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-1/2">
                            <label>วันที่เข้าพัก</label>
                            <input type="date" class="form-control" wire:model="createdAt">
                        </div>
                        <div class="w-1/2">
                            <label>ประเภทการพัก</label>
                            <select class="form-control" wire:model="stayType">
                                <option value="d">รายวัน</option>
                                <option value="m">รายเดือน</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">ที่อยู่</div>
                    <input type="text" class="form-control" wire:model="address">

                    <div class="mt-3">หมายเหตุ</div>
                    <textarea class="form-control" wire:model="remark"></textarea>
                </div>
                <div class="modal-footer justify-center">
                    <button class="btn-success" wire:click="save">
                        <i class="fa fa-check mr-2"></i>บันทึก
                    </button>
                    <button class="btn-secondary" wire:click="closeModal">
                        <i class="fa fa-times mr-2"></i>ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal ยืนยันการลบ -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        style="{{ $showModalDelete ? '' : 'display: none;' }}">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">ลบผู้เข้าพัก</h2>
            <p class="mb-6">คุณต้องการลบผู้เข้าพักนี้หรือไม่?</p>

            <div class="flex justify-center gap-4">
                <button class="btn-success" wire:click="delete">
                    <i class="fa fa-check mr-2"></i>
                    ยืนยัน
                </button>
                <button class="btn-secondary" wire:click="$set('showModalDelete', false)">
                    <i class="fa fa-times mr-2"></i>
                    ยกเลิก
                </button>
            </div>
        </div>
    </div>


    {{-- Modal ย้ายห้องพัก --}}
    <div class="modal fade @if($showModalMove) show d-block @endif" tabindex="-1" role="dialog"
        style="@if(!$showModalMove) display: none; @endif">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">ย้ายห้องพัก</h5>
                    <button type="button" class="close" wire:click="closeModalMove">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div>ห้องใหม่</div>
                    <select class="form-control" wire:model="roomIdMove">
                        <option value="">เลือกห้องพัก</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer justify-center">
                    <button class="btn-success" wire:click="move">
                        <i class="fa fa-check mr-2"></i>บันทึก
                    </button>
                    <button class="btn-secondary" wire:click="closeModalMove">
                        <i class="fa fa-times mr-2"></i>ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>