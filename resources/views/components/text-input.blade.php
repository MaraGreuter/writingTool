@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-bg[#52796F] border  rounded-md shadow-sm']) }}>
