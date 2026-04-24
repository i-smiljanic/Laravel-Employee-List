{{-- ============================================================
     BLADE COMPONENT: card
     File location: resources/views/components/card.blade.php
     Usage: <x-card> ... </x-card>
     ============================================================ --}}

{{-- @props defines the list of accepted properties for this component.
     - 'highlight' : optional boolean prop, defaults to FALSE if not passed
     
     Usage examples:
       <x-card>...</x-card>                  → highlight = false (default)
       <x-card :highlight="true">...</x-card> → highlight = true (red left border)
       <x-card highlight>...</x-card>         → shorthand for highlight = true --}}
@props(['highlight' => false])


<div
    {{-- @class is a Blade directive for conditional CSS classes.
         It accepts an array where:
         - KEY   = the CSS class name to apply
         - VALUE = the condition that must be TRUE for the class to be added

         'highlight' => $highlight : adds the .highlight class (red left border)
                                     ONLY when the $highlight prop is true
         'card'      (no condition) : ALWAYS adds the base .card class --}}
    @class(['highlight' => $highlight, 'card'])

    {{-- Also adds 'card' class directly via the standard HTML class attribute.
         NOTE: This duplicates the 'card' class already included in @class above.
         The @class directive and this class="card" will both apply — 
         consider removing one to keep the markup clean. --}}
    class="card"
>

    {{-- $slot renders whatever content is placed between the component tags.
         This is the default slot — any HTML or text passed inside
         <x-card> ... </x-card> will appear here.

         Example: <x-card><p>John Doe — Skill: 85</p></x-card> --}}
    {{ $slot }}

    {{-- $attributes merges any extra HTML attributes passed to the component
         (e.g., href, id, data-* attributes) onto this <a> tag.
         The 'btn' class is always applied for consistent button styling.

         Example usage in a Blade view:
           <x-card href="{{ route('employees.show', $employee->id) }}">
             ...
           </x-card>
         
         This renders as:
           <a href="/employees/5" class="btn">View Details</a> --}}
    <a {{ $attributes }} class="btn">View Details</a>
</div>