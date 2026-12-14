<x-app-layout  >
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <a class="inline-flex items-center border py-2 px-4 rounded-md bg-[#84A98C]"
               href="{{route('character.show', $character->id)}}">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M14.502 7.046h-2.5v-.928a2.122 2.122 0 0 0-1.199-1.954 1.827 1.827 0 0 0-1.984.311L3.71 8.965a2.2 2.2 0 0 0 0 3.24L8.82 16.7a1.829 1.829 0 0 0 1.985.31 2.121 2.121 0 0 0 1.199-1.959v-.928h1a2.025 2.025 0 0 1 1.999 2.047V19a1 1 0 0 0 1.275.961 6.59 6.59 0 0 0 4.662-7.22 6.593 6.593 0 0 0-6.437-5.695Z"/>
                </svg>
            </a>
            aanpassen: {{ $character->name }}
        </h2>
    </x-slot>
    @if (session('success'))
        <x-alert type="success" :message="session('success')"/>
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')"/>
    @endif




    <div x-data="{showConfirmModal: false}">
    <div x-cloak x-show="showConfirmModal"

         class="overflow-auto bg-gray-400  flex  items-end justify-center p-4 pb-8 backdrop-blur-md" role="dialog">
        <form
            class="border-b border-outline inset-0  m-6 "
            method="POST" action="{{route('character.delete', $character->id)}}">
            @csrf
            @method('DELETE')
            <p>verwijder (object)</p>
            <x-danger-button type="submit">ja</x-danger-button>
            <x-secondary-button class="modal-close" x-on:click="showConfirmModal = false">nee</x-secondary-button>
        </form>
    </div>
    <div class="rounded p-5 overflow-auto  h-screen mx-20 bg-gray-200 " >

        <div class="grid grid-cols-2 justify-center">
            <x-dropdown class="col-start-1">
                <x-slot name="trigger">
                    <x-secondary-button>voeg veld toe</x-secondary-button>
                </x-slot>
                <x-slot name="content">

                    @foreach($fields as $field)
                        <button class="w-full p-3 block" id="fieldInput" onclick="checkIfEmpty(this.value);"
                                value="{{$field->name}}">{{$field->name}}</button>
                    @endforeach
                </x-slot>
            </x-dropdown>


            <form enctype="multipart/form-data" class="mx-5 col-start-2" action="{{route('character.update', $character->id)}}" method="POST" id="createForm">
                @csrf
                @method('PUT')
                <x-primary-button type="submit">
                    <svg class="w-6 h-6 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                         height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                              d="M5 3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7.414A2 2 0 0 0 20.414 6L18 3.586A2 2 0 0 0 16.586 3H5Zm3 11a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6H8v-6Zm1-7V5h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1Z"
                              clip-rule="evenodd"/>
                        <path fill-rule="evenodd" d="M14 17h-4v-2h4v2Z" clip-rule="evenodd"/>
                    </svg>
                </x-primary-button>
                <x-input-label for="name">Naam</x-input-label>
                <x-text-input type="text" id="name" value="{{old('name', $character->name)}}" name="name" required/>
                <div class="border-bg-red col-start 2  border-2 m-4 border-solid rounded-md">
                    @if($character->image)
                        <img width="300" height="400" src="{{asset('storage/'.$character->image)}}"   alt="character image">
                    @else
                        <span class="text-gray-400">geen plaatje gevonden</span>
                    @endif
                </div>
                <input type="file" name="image">

            </form>

            <div id="charDiv" class="flex flex-col">
                @if($character->info)
                    @foreach($info as $info)
                        <label name="{{$info['name']}}" for="{{$info['name']}}">{{$info['name']}}</label>
                        <input name="{{$info['name']}}" id="{{$info['name']}}" value="{{old('value',$info['value'])}}">
                        <button name="{{$info['name']}}" class="cursor-pointer bg-red" onclick="removeField(this.name)">x</button>
                    @endforeach
                @endif
            </div>
            <div class="col-start-2 m-4">
            <x-danger-button x-on:click="showConfirmModal = true">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                </svg>
            </x-danger-button>
            </div>
        </div>

    </div>
    </div>
</x-app-layout>
<x-fields-script/>


