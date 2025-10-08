@extends('layouts.default')

@push('head')
    @vite(['resources/js/forgot-password.js'])
@endpush

@section('title')
    Jungfrau | Forgot Password
@endsection

@section('maincontent')
    <div class="flex h-screen w-screen flex-col justify-between">
        <div class="my-5 flex h-full w-screen items-center justify-center">
            <div class="mx-auto flex w-[90%] flex-col items-center justify-center md:w-1/2 lg:w-1/3">
                <div class="w-full rounded-lg bg-white p-6 shadow sm:max-w-md sm:p-8 md:mt-0">
                    <h2 class="mb-1 text-xl leading-tight font-bold tracking-tight text-gray-900 md:text-2xl">
                        Change Password
                    </h2>
                    <form class="mt-4 space-y-4 md:space-y-5 lg:mt-5" action="#" id="forgotPasswordForm">
                        <div class="mb-5 inline-flex w-full rounded-md shadow-xs" role="group">
                            <button
                                type="button"
                                class="w-1/2 rounded-s-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:text-blue-700 focus:ring-2 focus:ring-blue-700 disabled:pointer-events-none disabled:bg-gray-200"
                                id="emailBtn"
                                disabled
                            >
                                Email
                            </button>
                            <button
                                type="button"
                                class="w-1/2 rounded-e-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:text-blue-700 focus:ring-2 focus:ring-blue-700 disabled:pointer-events-none disabled:bg-gray-200"
                                id="phoneBtn"
                            >
                                Phone Number
                            </button>
                        </div>

                        <div class="mb-5 hidden" id="phoneContainer">
                            <label for="phone-input" class="mb-2 block text-sm font-medium text-gray-900">
                                Your phone number
                            </label>
                            <div class="flex items-center">
                                <button
                                    id="dropdown-phone-button"
                                    data-dropdown-toggle="dropdown-phone"
                                    class="z-10 inline-flex shrink-0 items-center rounded-s-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-center text-sm font-medium text-gray-900 hover:bg-gray-200 focus:ring-4 focus:ring-gray-100 focus:outline-none"
                                    type="button"
                                >
                                    <span class="fi fi-id me-2"></span>
                                    +62
                                    <svg
                                        class="ms-2.5 h-2.5 w-2.5"
                                        aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 10 6"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="m1 1 4 4 4-4"
                                        />
                                    </svg>
                                </button>
                                <div
                                    id="dropdown-phone"
                                    class="shadow-s z-10 hidden w-52 divide-y divide-gray-100 rounded-lg bg-white"
                                >
                                    <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdown-phone-button">
                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-id me-2"></span>
                                                    Indonesia (+62)
                                                </span>
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-us me-2"></span>
                                                    United States (+1)
                                                </span>
                                            </button>
                                        </li>

                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-gb me-2"></span>
                                                    United Kingdom (+44)
                                                </span>
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-au me-2"></span>
                                                    Australia (+61)
                                                </span>
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-de me-2"></span>
                                                    Germany (+49)
                                                </span>
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                type="button"
                                                class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                role="menuitem"
                                            >
                                                <span class="inline-flex items-center">
                                                    <span class="fi fi-fr me-2"></span>
                                                    France (+33)
                                                </span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                <label for="phone-input" class="sr-only mb-2 text-sm font-medium text-gray-900">
                                    Phone number:
                                </label>
                                <div class="relative w-full">
                                    <input
                                        type="text"
                                        id="phone-input"
                                        name="phone-input"
                                        class="z-20 block w-full rounded-e-lg border border-s-0 border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                        pattern="[0-9]{1,}"
                                        minlength="6"
                                        maxlength="15"
                                        placeholder="81233333333"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="mb-5" id="emailContainer">
                            <label for="email" class="mb-2 block text-sm font-medium text-gray-900">Your email</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                placeholder="name@company.com"
                                required
                            />
                        </div>

                        <div class="mb-5">
                            <label for="password" class="mb-2 block text-sm font-medium text-gray-900">
                                New password
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                minlength="8"
                                maxlength="50"
                                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{1,}"
                                required
                            />
                            <div class="mt-2 hidden" id="messagePass">
                                <p class="text-sm">Password must contain the following:</p>
                                <p id="lowerMsg" class="invalid text-sm">
                                    A
                                    <b>lowercase</b>
                                    letter
                                </p>
                                <p id="upperMsg" class="invalid text-sm">
                                    An
                                    <b>uppercase</b>
                                    letter
                                </p>
                                <p id="numberMsg" class="invalid text-sm">
                                    A
                                    <b>number</b>
                                </p>
                                <p id="lengthMsg" class="invalid text-sm">
                                    <b>8-50 characters</b>
                                </p>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="confirm-password" class="mb-2 block text-sm font-medium text-gray-900">
                                Confirm password
                            </label>
                            <input
                                type="password"
                                id="confirm-password"
                                name="confirm-password"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                minlength="8"
                                maxlength="50"
                                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{1,}"
                                required
                            />
                            <div class="mt-2 hidden" id="messageConfirmPass">
                                <p class="invalid text-sm">Passwords do not match!</p>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none"
                        >
                            Reset password
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </div>
@endsection
