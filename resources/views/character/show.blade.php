<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <a class="inline-flex items-center border py-2 px-4 rounded-md bg-[#84A98C]" href="{{route('character.index')}}">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.502 7.046h-2.5v-.928a2.122 2.122 0 0 0-1.199-1.954 1.827 1.827 0 0 0-1.984.311L3.71 8.965a2.2 2.2 0 0 0 0 3.24L8.82 16.7a1.829 1.829 0 0 0 1.985.31 2.121 2.121 0 0 0 1.199-1.959v-.928h1a2.025 2.025 0 0 1 1.999 2.047V19a1 1 0 0 0 1.275.961 6.59 6.59 0 0 0 4.662-7.22 6.593 6.593 0 0 0-6.437-5.695Z"/>
                </svg>
            </a>
            <a class="inline-flex  items-center border py-2 px-4 mr-4 rounded-md bg-[#84A98C]" href="{{route('character.edit', $character->id)}}">
                <svg class=" w-6 h-6  text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                </svg>
            </a>
            {{$character->name}}
        </h2>
    </x-slot>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif

    <div class="flex justify-center mt-5">


        <div class="rounded p-2 overflow-auto w-full h-screen mx-20 bg-gray-200 grid  grid-cols-2 gap-3 ">

            <div class="border-bg-red  border-2 m-4 border-solid rounded-md">
                @if($character->image)
                    <img  width="300" height="400" src="{{asset('storage/'.$character->image)}}" alt="{{$character->name}}">
                @else
                    <span class="text-gray-400">geen plaatje gevonden</span>
                @endif
            </div>

            <div class="col-start-2 row-start-1 flex  flex-col rounded-md border p-5 border-gray-300">
                <b>naam:</b>
                <span> {{$character->name}}</span>
                @forelse($info as $info)
                    <h1 class="text-2xl">{{$info['name']}}:</h1>
                    <span> {{$info['value']}}</span>
                @empty
                    <span class="text-gray-400">  geen velden gevonden</span>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
