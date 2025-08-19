<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-2 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end h-16">
            <!-- 左側：ロゴ部分 -->
            <div class="flex items-end">
                <h1 class="text-black text-7xl w-auto">Praxis</h1>
                <a href="https://www.dynamis.llc/" target="_blank" class="ml-4">
                    <img src="{{ asset('images/Dynamis_logo_small-removebg-preview.png') }}" alt="dynamisロゴ">
                </a> 
            </div>

            <!-- 右側：常に表示されるボタン群 -->
            <div class="flex items-center space-x-4">
                <button class="border border-orange-400 text-gray-700 bg-white hover:bg-gray-50 px-4 py-2 rounded-md">
                    コース一覧
                </button>

                 <button class="border border-orange-400 text-gray-700 bg-white hover:bg-gray-50 px-4 py-2 rounded-md">
                    ログイン
                </button>

                 <button class="text-white bg-orange-400 hover:bg-orange-600 px-4 py-2 rounded-md">
                    新規登録
                </button>
                
                @guest
                    <!-- 未ログイン時：ログインと新規登録ボタン -->
                    <button class="border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 px-4 py-2 rounded-md">
                        ログイン
                    </button>
                    <button class="bg-orange-500 text-white hover:bg-orange-600 px-4 py-2 rounded-md">
                        新規登録
                    </button>
                @else
                    <!-- ログイン時：ユーザードロップダウン -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endguest
            </div>
        </div>
    </div>
</nav>
