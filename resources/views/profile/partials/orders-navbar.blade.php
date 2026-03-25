<!-- Status Navbar -->
<div class="bg-white shadow-md rounded-2xl p-3 mb-6">
    <div class="flex flex-wrap gap-2">

        <a href="{{ route('profile.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium bg-indigo-600 text-white">
            All
        </a>

        <a href="{{ route('profile.pay') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-100 text-gray-600">
            To Pay
        </a>

        <a href="{{ route('profile.ship') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-100 text-gray-600">
            To Ship
        </a>

        <a href="{{ route('profile.receive') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-100 text-gray-600">
            To Receive
        </a>

        <a href="{{ route('profile.complete') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-green-100 text-gray-600">
            Completed
        </a>

        <a href="{{ route('profile.return') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-yellow-100 text-gray-600">
            Return
        </a>

        <a href="{{ route('profile.cancelled') }}"
            class="px-4 py-2 rounded-xl text-sm font-medium hover:bg-red-100 text-gray-600">
            Cancelled
        </a>

    </div>
</div>
