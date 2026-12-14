<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <a class="inline-flex items-center border mrr-3 py-2 px-4 rounded-md bg-[#84A98C]" href="{{route('character.index')}}">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.502 7.046h-2.5v-.928a2.122 2.122 0 0 0-1.199-1.954 1.827 1.827 0 0 0-1.984.311L3.71 8.965a2.2 2.2 0 0 0 0 3.24L8.82 16.7a1.829 1.829 0 0 0 1.985.31 2.121 2.121 0 0 0 1.199-1.959v-.928h1a2.025 2.025 0 0 1 1.999 2.047V19a1 1 0 0 0 1.275.961 6.59 6.59 0 0 0 4.662-7.22 6.593 6.593 0 0 0-6.437-5.695Z"/>
                </svg>
            </a>
            {{ __('Nieuw personage aanmaken') }}
        </h2>
    </x-slot>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
    @if($errors->any())
        @foreach ($errors->all() as $error)
            <x-alert type="error" message="{{$error}}"></x-alert>

        @endforeach
        @endif
    <div class="rounded p-5 overflow-auto h-screen mx-20 bg-gray-200 flex flex-row ">
    <div class="grid grid-cols-2">
        <x-dropdown class="col-start-1">
            <x-slot name="trigger">
                <x-secondary-button>voeg veld toe</x-secondary-button>
            </x-slot>
            <x-slot name="content">
                @foreach($fields as $field)
                    <button class="w-full p-3 block" id="fieldInput" onclick=" checkIfEmpty(this.value);" value="{{$field->name}}">{{$field->name}}</button>
                @endforeach
            </x-slot>
        </x-dropdown>

        <form enctype="multipart/form-data" class="mx-5 col-start-2" action="{{route('character.store')}}"
              method="POST" id="createForm">
            @csrf

            <x-primary-button type="submit">
                <svg class="w-6 h-6 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M5 3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7.414A2 2 0 0 0 20.414 6L18 3.586A2 2 0 0 0 16.586 3H5Zm3 11a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6H8v-6Zm1-7V5h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M14 17h-4v-2h4v2Z" clip-rule="evenodd"/>
                </svg>
            </x-primary-button>
            <x-input-label for="name">Naam</x-input-label>
            @error('name')
            <span>{{$message}}</span>
            @enderror
            <x-text-input id="name" name="name" required/>
            <input accept="image/*" type="file" name="image">
            @error('image')
            <span>{{$message}}</span>
            @enderror
        </form>
        <div id="charDiv">

        </div>
    </div>
    </div>
</x-app-layout>
<x-fields-script/>
