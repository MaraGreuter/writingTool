<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <a class="inline-flex items-center border py-2 px-4 rounded-md bg-[#84A98C]" href="{{route('dashboard')}}">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.502 7.046h-2.5v-.928a2.122 2.122 0 0 0-1.199-1.954 1.827 1.827 0 0 0-1.984.311L3.71 8.965a2.2 2.2 0 0 0 0 3.24L8.82 16.7a1.829 1.829 0 0 0 1.985.31 2.121 2.121 0 0 0 1.199-1.959v-.928h1a2.025 2.025 0 0 1 1.999 2.047V19a1 1 0 0 0 1.275.961 6.59 6.59 0 0 0 4.662-7.22 6.593 6.593 0 0 0-6.437-5.695Z"/>
                </svg>
            </a>
            <a class="inline-flex items-center border py-2 px-4 rounded-md bg-[#84A98C]" href="{{route('character.create')}}">
                <svg class="w-6 h-6  text-gray-200 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5"/>
                </svg>
            </a>
            {{ __('personages') }}

        </h2>
    </x-slot>


    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
<div class="flex justify-center mt-5 ">
    <div class="rounded p-5 overflow-auto w-full h-screen mx-20 bg-gray-200 flex flex-col ">

        <ul>


        @forelse ($characters as $character)
            <li class="hover:bg-[#84A98C] h-15 rounded-md ">
                <a  href="{{route('character.show', $character->id)}}">
            <div  class="flex  m-3 justify-even">
            <div>
                @if($character->image)
                <img class="h-12 w-12 rounded-full mr-4" src="{{asset('storage/'.$character->image)}}" alt="character image" >
                @else
                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAYAAACqaXHeAAAB/0lEQVR4Xu1VMYoCQRBsQxERwVDEB+gD9AFiLBia+ihTQ8FYTMw0MVMwFWPBwMDwjh6sub5G7nYP95KpSnZ3pqenu2a2qrTf7z8kYZRIAG8AfwFqQMIaSBGkC9AF6AJ0AboAbTBh0AXoAnQBugBdIGEToAvQBegCdAG6AF3gnTZ4u91ks9nIaDSKY8DhcJDdbhfeO52O9Pv950xx0HoWi4W0220ZDAZxHHi7CM5mM2k0Gi8JWK/Xcj6fZTqdxrGi8ScC5vN5eFYqFbler+HdFn25XGS1WsXv8Xgs9Xo9rHs8HmGsXC7LZDJ5Rnw1DwyHQ2m1WrJcLuMetsjtdivH4zHGYb3upUBTyGlJt/UhJjcB2ohudr/fQzJcWSTHty1MSfjpBqBZkGm//UllIQAk+1gcoJ3LTYBCE6Aw3zCa8PNZCfDrFDa3b+oVAWgK2qKx1Wr1W15PrEdmApDAn6Kfz0qAv0kK2+TpdMpNQK/Xk1qt9i2vr88jNwH/dQPsqeYhoNlshrnCCPAnZwt7pwbYprrdbsir+I0AjS1EA2wCbAigeQUIUaBRwBOg0L3gHL5IxCt0LssNUAJQs13ncwMvCUgJJIA3gL8ANYAimJLqe1AEKYIUQYogRTBKYoKgCFIEKYIUQYpgguIfQRGkCFIEKYIUwSiJCYIiSBGkCKYtgp81Kdcft88R6wAAABBkZUJHRjU4NjE0ODA5NzFEODZDMHumocEAAAAASUVORK5CYII="
                         width="64" height="64" alt="Placeholder">
                    @endif
            </div>
            <div class="px-6 pb-2 flex flex-row ">


                <span class="text-xl px-4 font-medium">{{$character->name ?? 'name not found'}}</span>

                @empty
                    <span>geen personages gevonden</span>

            </div>
            </div>
                <hr class="h-px my-8 bg-neutral-quaternary border-0">
                </a>
            </li>

        @endforelse
        </ul>
    </div>

</div>


</x-app-layout>
