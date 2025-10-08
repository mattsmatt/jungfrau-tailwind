@extends("layouts.default")

@section("title")
    Jungfrau | View Nationalities
@endsection

@section("maincontent")
    @include("layouts.header")

    <div class="p-4 md:p-6">
        <h1 class="text-2xl">List of Nationalities</h1>
        <hr class="my-2" />
        <a href="./user/create">
            <button
                type="button"
                class="mb-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none"
            >
                Add Nationality
            </button>
        </a>

        @if (session("message"))
            <div
                class="mb-4 flex items-center rounded-lg border border-blue-300 bg-blue-50 p-4 text-sm text-blue-800"
                role="alert"
            >
                <svg
                    class="me-3 inline h-4 w-4 shrink-0"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"
                    />
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    {{ session("message") }}
                </div>
            </div>
        @endif

        <div class="w-full rounded-lg border border-gray-200 bg-white shadow-sm">
            <div
                class="block w-full rounded-t-lg border-0 border-b border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-900"
            >
                <form class="w-[350px]">
                    <div class="flex items-center gap-2">
                        @if (Request()->keyword != "")
                            <a href="./user" class="btn btn-info">Reset</a>
                        @endif

                        <input
                            type="text"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Find Nationality..."
                            aria-describedby="btnFindUser"
                            name="keyword"
                            value="{{ Request()->keyword }}"
                        />
                        <button
                            type="button"
                            class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800 focus:ring-4 focus:ring-green-300 focus:outline-none"
                            type="submit"
                            id="btnFindUser"
                        >
                            Search
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-left text-sm text-gray-500 rtl:text-right dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                            <tr>
                                <th scope="col" class="px-6 py-3">No</th>
                                <th scope="col" class="px-6 py-3">Full Name</th>
                                <th scope="col" class="px-6 py-3">Email</th>
                                <th scope="col" class="px-6 py-3">Password</th>
                                <th scope="col" class="px-6 py-3">Created At</th>
                                <th scope="col" class="px-6 py-3">Updated At</th>
                                <th scope="col" class="px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($userData as $item)
                                <tr class="border-b border-gray-200 odd:bg-white even:bg-gray-50">
                                    <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap text-gray-900">
                                        {{ $loop->iteration }}
                                    </th>
                                    <td class="px-6 py-4">{{ $item->name }}</td>
                                    <td class="px-6 py-4">{{ $item->email }}</td>
                                    <td class="px-6 py-4">{{ $item->password }}</td>
                                    <td class="px-6 py-4">{{ $item->created_at }}</td>
                                    <td class="px-6 py-4">{{ $item->updated_at }}</td>
                                    <td class="px-6 py-4">
                                        <!-- Button trigger modal -->
                                        <button
                                            type="button"
                                            data-modal-toggle="destroy{{ $item->id }}"
                                            data-modal-target="destroy{{ $item->id }}"
                                            @if (strcmp($item->firstName, "Administrator") == 0)
                                                disabled
                                                class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100"
                                            @else
                                                class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2"
                                            @endif
                                        >
                                            Delete
                                        </button>
                                        <a
                                            href="./user/{{ $item->id }}/edit"
                                            class="me-2 mb-2 rounded-lg bg-yellow-400 px-5 py-2.5 text-sm font-medium text-white hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 focus:outline-none"
                                        >
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="border-b border-gray-200 bg-white">
                                    <td colspan="7" class="px-6 py-4 text-center">Data not found!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        @foreach ($userData as $item)
            <div
                class="fade fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0"
                id="destroy{{ $item->id }}"
                tabindex="-1"
                aria-labelledby="destroyLbl"
                aria-hidden="true"
            >
                <div class="modal-dialog">
                    <form action="./user/{{ $item->id }}" class="relative rounded-lg bg-white shadow-sm" method="POST">
                        @csrf
                        @method("DELETE")
                        <div class="flex items-center justify-between rounded-t border-b p-4 md:p-5">
                            <h1 class="text-xl font-semibold text-gray-900" id="destroyLbl">Confirmation</h1>
                            <button
                                type="button"
                                class="rounded-lg bg-red-700 p-1 text-sm font-medium text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300 focus:outline-none"
                                data-modal-hide="destroy{{ $item->id }}"
                                aria-label="Close"
                            >
                                <svg
                                    width="25px"
                                    height="25px"
                                    stroke-width="1.5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                    color="#ffffff"
                                >
                                    <path
                                        d="M6.75827 17.2426L12.0009 12M17.2435 6.75736L12.0009 12M12.0009 12L6.75827 6.75736M12.0009 12L17.2435 17.2426"
                                        stroke="#ffffff"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    ></path>
                                </svg>
                            </button>
                        </div>
                        <div class="space-y-4 p-4 md:p-5">
                            Are you sure you want to delete nationality {{ $item->name }}?
                        </div>
                        <div class="flex items-center rounded-b border-t border-gray-200 p-4 md:p-5">
                            <button
                                type="button"
                                class="me-2 mb-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 focus:outline-none"
                                data-modal-hide="destroy{{ $item->id }}"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="me-2 mb-2 rounded-lg bg-red-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300 focus:outline-none"
                            >
                                Delete Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section("footer")
    @include("layouts.footer")
@endsection
