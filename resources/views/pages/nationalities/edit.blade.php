@extends('layouts.default')

@section('header')
    @include('layouts.header')
@endsection

@section('maincontent')
    <div class="p-4 md:p-6">
        <h1 class="text-2xl">Update User Data</h1>
        <hr class="my-2" />
        <div class="w-full rounded-lg border border-gray-200 bg-white shadow-sm">
            <div
                class="block w-full rounded-t-lg border-0 border-b border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-900"
            >
                Update User Data
            </div>
            <div class="card-body p-2.5">
                <form action="user/{{ $userData->id }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2 block text-sm font-medium text-gray-900">Full Name</label>
                                <input
                                    type="text"
                                    class="block rounded-lg border border-gray-300 bg-gray-50 text-base text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                    name="name"
                                    value="{{ $userData->name }}"
                                />

                                @error('name')
                                    <div class="mt-2 block text-sm text-red-700">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2 block text-sm font-medium text-gray-900">Email</label>
                                <input
                                    type="email"
                                    class="block rounded-lg border border-gray-300 bg-gray-50 text-base text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                    name="email"
                                    value="{{ $userData->email }}"
                                />

                                @error('email')
                                    <div class="mt-2 block text-sm text-red-700">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2 block text-sm font-medium text-gray-900">Password</label>
                                <input
                                    type="password"
                                    class="block rounded-lg border border-gray-300 bg-gray-50 text-base text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                    name="password"
                                    value="{{ $userData->password }}"
                                />

                                @error('password')
                                    <div class="mt-2 block text-sm text-red-700">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2 block text-sm font-medium text-gray-900">Confirm Password</label>
                                <input
                                    type="password"
                                    class="block rounded-lg border border-gray-300 bg-gray-50 text-base text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                                    name="confirmPassword"
                                    value="{{ old('confirmPassword') }}"
                                />

                                @error('confirmPassword')
                                    <div class="mt-2 block text-sm text-red-700">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 mt-3">
                            <button
                                type="submit"
                                class="mb-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none"
                            >
                                Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
