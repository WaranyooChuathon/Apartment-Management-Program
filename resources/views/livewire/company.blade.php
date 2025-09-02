<div>
    <div class="content-header">ข้อมูลสถานประกอบการ</div>
    <form>
        <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
                <label for="first_name" class=".header-text-black-borad">First name</label>
                <input type="text" id="first_name" class="input-forms-gary" placeholder="John" required />
            </div>
            <div>
                <label for="last_name" class=".header-text-black-borad">Last name</label>
                <input type="text" id="last_name" class="input-forms-gary" placeholder="Doe" required />
            </div>
            <div>
                <label for="company" class=".header-text-black-borad">Company</label>
                <input type="text" id="company" class="input-forms-gary" placeholder="Flowbite" required />
            </div>
            <div>
                <label for="phone" class=".header-text-black-borad">Phone number</label>
                <input type="tel" id="phone" class="input-forms-gary" placeholder="123-45-678"
                    pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}" required />
            </div>
            <div>
                <label for="website" class=".header-text-black-borad">Website URL</label>
                <input type="url" id="website" class="input-forms-gary" placeholder="flowbite.com" required />
            </div>
            <div>
                <label for="visitors" class=".header-text-black-borad">Unique visitors (per month)</label>
                <input type="number" id="visitors" class="input-forms-gary" placeholder="" required />
            </div>
        </div>
        <div class="mb-6">
            <label for="email" class=".header-text-black-borad">Email address</label>
            <input type="email" id="email" class="input-forms-gary" placeholder="john.doe@company.com" required />
        </div>
        <div class="mb-6">
            <label for="password" class=".header-text-black-borad">Password</label>
            <input type="password" id="password" class="input-forms-gary" placeholder="•••••••••" required />
        </div>
        <div class="mb-6">
            <label for="confirm_password" class=".header-text-black-borad">Confirm password</label>
            <input type="password" id="confirm_password" class="input-forms-gary" placeholder="•••••••••" required />
        </div>
        <div class="flex items-start mb-6">
            <div class="flex items-center h-5">
                <input id="remember" type="checkbox" value=""
                    class="w-4 h-4 border border-gray-300 rounded-sm bg-gray-50 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800"
                    required />
            </div>
            <label for="remember" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">I agree with the <a
                    href="#" class="text-blue-600 hover:underline dark:text-blue-500">terms and conditions</a>.</label>
        </div>
        <button type="submit"
            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
        <div class="mb-6">
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="multiple_files">Upload
                multiple
                files</label>
            <input
                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                id="multiple_files" type="file" multiple>
        </div>

    </form>
</div>