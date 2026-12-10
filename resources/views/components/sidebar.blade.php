        <aside
            class="hidden sm:block z-50 fixed place-items-center left-0 no-scrollbar transition-[width] p-4 duration-500 h-screen overflow-auto"
            x-cloak :class="{ 'w-[18%]': aside, 'w-[5%]': !aside }" x-transition>

            <div class='rounded-[16px] w-full shadow-md shadow-black/75 bg-green-300/65'>
                <div class="p-2 text-center">
                    <img src="https://ui-avatars.com/api/?name={{ session(config('app.generic_doctor_id')) ?? auth()->user()->name }}"
                        alt="" class="rounded-full w-12 m-auto">
                    <p x-show="aside" class="font-bold">
                        {{ session(config('app.generic_doctor_id')) ?? auth()->user()->name }}</p>
                    <p x-show="aside">{{ auth()->user()->department->name }}</p>
                </div>
                <nav class="navbar-nav no-print w-full block">
                    <ul class="nav overflow-y px-1">
                        <li class="nav-item" :class="aside ? 'py-1' : 'py-2 text-lg'">
                            <a href="{{ route('dashboard') }}" class="flex-center gap-x-2 duration-200 p-[4px]"
                                :class="!aside ? 'justify-center transform hover:scale-125' : ''">
                                <i class="fa fa-home"></i>
                                <span x-show="aside">Dashboard</span>
                            </a>
                        </li>

                        @foreach ($routes as $map)
                            <li class="nav-item"
                                x-data='{
                open: false,
                toggle: function() {
                    this.open = !this.open;
                    localStorage.setItem(`nav-${this.label}`, this.open ? 1 : 0);
                },
                label: @json($map['label'][0])
            }'
                                x-init="open = localStorage.getItem(`nav-${label}`) == 1">
                                <div class="flex-center gap-x-2 cursor-pointer duration-200" x-on:click="toggle()">
                                    <i class="fa {{ @$map['label'][1] }}"></i>
                                    <span>{{ @ucfirst($map['label'][0]) }}</span>
                                    <i class="fa ml-auto"
                                        :class="{ 'fa-caret-right': !open, 'fa-caret-down': open, }"></i>
                                </div>

                                <ul x-transition x-show="open && aside" class="ps-4">
                                    @foreach ($map['routes'] as $label => $routeInfo)
                                        <li class="nav-item">
                                            <a href="{{ @$routeInfo[0] }}" class="flex-center gap-x-2  duration-200">
                                                <i class="fa {{ @$routeInfo[1] }}"></i>
                                                <span>{{ @$label }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach

                        <li class="nav-item" :class="aside ? 'py-1' : 'py-2 text-lg'">
                            <a href="{{ route('resources') }}" class="flex-center gap-x-2  duration-200 p-[4px]"
                                :class="!aside ? 'justify-center transform hover:scale-125' : ''">
                                <i class="fa fa-gear"></i>
                                <span x-show="aside">Resource Center</span>
                            </a>
                        </li>
                        <li class="nav-item" :class="aside ? 'py-1' : 'py-2 text-lg'">
                            <a href="{{ route('user-profile') }}" class="flex-center gap-x-2  duration-200 p-[4px]"
                                :class="!aside ? 'justify-center transform hover:scale-125' : ''">
                                <i class="fa fa-gear"></i>
                                <span x-show="aside">Settings</span>
                            </a>
                        </li>
                        <li class="nav-item" :class="aside ? 'py-1' : 'py-2 text-lg'">
                            <a href="{{ route('logout') }}" class="flex-center gap-x-2  duration-200 p-[4px]"
                                :class="!aside ? 'justify-center transform hover:scale-125' : ''">
                                <i class="fa fa-sign-out"></i>
                                <span x-show="aside">Log out</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

        </aside>
