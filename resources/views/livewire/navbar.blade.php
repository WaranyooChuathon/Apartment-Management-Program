<div class="navbar">
    <div
        class="bg-white dark:bg-gray-900 fixed w-full z-20 top-0 start-0 border-b border-gray-200 dark:border-gray-600">
        <div class="w-full flex items-center px-4 py-4">
            <!-- โลโก้ -->
            <a href="#" class="flex items-center space-x-5">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Flowbite Logo">
                <span class="text-2xl font-semibold dark:text-white">Bann Cha Dee : </span>
                <span class="username"> {{ $user_name }} : {{ $userLevel }}</span>
            </a>

            <button wire:click="editProfile"
                class="border border-blue-400 text-blue-400 hover:bg-blue-400 hover:text-white px-6 py-3 rounded-2xl mr-2">
                <i class="fa-solid fa-user me-2"></i>
                แก้ไขข้อมูล
            </button>

            <!-- ดันขวาสุด -->
            <div class="ml-auto">
                <button type="button"
                    class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2"
                    wire:click="$set('showModal', true)">
                    Logout
                </button>
            </div>
        </div>

        {{-- ✅ Modal เขียนเอง --}}
        @if ($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                    <div class="text-center">
                        <div><i class="fa-solid fa-question text-red-500 text-5xl"></i></div>
                        <div class="text-3xl font-bold text-gray-800 mt-3">ออกจากระบบ</div>
                        <div class="text-gray-800 mt-3 text-2xl">คุณต้องการออกจากระบบหรือไม่</div>
                    </div>
                    <div class="flex justify-center mt-6">
                        <button class="bg-red-500 text-white px-4 py-2 rounded mr-2" wire:click="logout">
                            <i class="fa-solid fa-check mr-1"></i> ยืนยัน
                        </button>
                        <button class="bg-gray-300 px-4 py-2 rounded" wire:click="$set('showModal', false)">
                            <i class="fa-solid fa-xmark mr-1"></i> ยกเลิก
                        </button>
                    </div>
                </div>
            </div>
        @endif


        @if ($showModalEdit)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                    <div class="text-2xl font-semibold text-gray-800 text-center mb-4">แก้ไขข้อมูลส่วนตัว</div>

                    @if ($errors->any())
                        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div>
                        <label class="block text-gray-700 mb-1">Username</label>
                        <input type="text" wire:model="username"
                            class="w-full text-gray-700 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
                    </div>

                    <div class="mt-4">
                        <label class="block text-gray-700 mb-1">Password ใหม่</label>
                        <input type="password" wire:model="password"
                            class="w-full border text-gray-700 border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
                    </div>

                    <div class="mt-4">
                        <label class="block text-gray-700 mb-1">ยืนยัน Password ใหม่</label>
                        <input type="password" wire:model="password_confirm"
                            class="w-full border text-gray-700 border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
                    </div>

                    <div class="flex justify-center mt-6">
                        <button class="bg-green-500 text-white px-4 py-2 rounded mr-2 hover:bg-green-600"
                            wire:click="updateProfile">
                            <i class="fa-solid fa-check mr-1"></i> ยืนยัน
                        </button>
                        <button class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400"
                            wire:click="$set('showModalEdit', false)">
                            <i class="fa-solid fa-xmark mr-1"></i> ยกเลิก
                        </button>
                    </div>

                    @if ($saveSuccess)
                        <div class="alert alert-success">
                            <i class="fa-solid fa-check mr-2"></i>
                            บันทึกข้อมูลสำเร็จ
                        </div>
                    @endif

                </div>
            </div>
        @endif



    </div>

</div>