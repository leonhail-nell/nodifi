@foreach($data as $row)
<div class="flex flex-row justify-start align-center py-2">
    <p class="text-xl">
        <strong >{{$row['user']['name']}}</strong>
        @if($row['valid'])
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="48" height="48" class="inline-block text-green-500 float-right" role="presentation">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        @else
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"  width="48" height="48"  class="inline-block text-red-500 float-right">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
       @endif
</div>

<div>
    @if($row['e'])
    <strong>Error: </strong> {{$row['e']}}
    @endif

   @if(count($row['messages']) > 0)
    <strong class="text-l">Validation Errors</strong>

    <div class="py-2">
        <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-lg shadow mt-3 py-2 px-6 divide-y divide-gray-100 dark:divide-gray-700">
            @foreach($row['messages'] as $error)
            <div class="flex flex-col -mx-6 px-6 py-2 space-y-2 md:flex-row @sm/peekable:flex-row @md/modal:flex-row md:py-0 @sm/peekable:py-0 @md/modal:py-0 md:space-y-0 @sm/peekable:space-y-0 @md/modal:space-y-0">
                <div class="md:w-1/4 @sm/peekable:w-1/4 @md/modal:w-1/4 md:py-3 @sm/peekable:py-3 @md/modal:py-3"><h4 class="font-normal @sm/peekable:break-all">{{$error}}</h4></div>
            </div>
            @endforeach
        </div>
    </div>

    @endif
</div>

<div class="flex flex-col justify-start">
    <p class="text-l">
        <strong>Additional Data - MyCRM</strong>
    </p>

    <div class="py-4">
        <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-lg shadow mt-3 py-2 px-6 divide-y divide-gray-100 dark:divide-gray-700">
            @foreach($row['mycrm'] as $key => $value)
            <div class="flex flex-col -mx-6 px-6 py-2 space-y-2 md:flex-row @sm/peekable:flex-row @md/modal:flex-row md:py-0 @sm/peekable:py-0 @md/modal:py-0 md:space-y-0 @sm/peekable:space-y-0 @md/modal:space-y-0">
                <div class="md:w-1/4 @sm/peekable:w-1/4 @md/modal:w-1/4 md:py-3 @sm/peekable:py-3 @md/modal:py-3"><h4 class="font-normal @sm/peekable:break-all">{{$key}}</h4></div>
                <div class="break-all md:w-3/4 @sm/peekable:w-3/4 @md/modal:w-3/4 md:py-3 @sm/peekable:py-3 md/modal:py-3 lg:break-words @md/peekable:break-words @lg/modal:break-words"><p class="flex items-center">{{$value}}</p></div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="flex flex-col justify-start">
    <p class="text-l">
        <strong>Additional Data - Nodifi</strong>
    </p>

    <div class="py-4">
        <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-lg shadow mt-3 py-2 px-6 divide-y divide-gray-100 dark:divide-gray-700">
            @foreach($row['data'] as $key => $value)
            <div class="flex flex-col -mx-6 px-6 py-2 space-y-2 md:flex-row @sm/peekable:flex-row @md/modal:flex-row md:py-0 @sm/peekable:py-0 @md/modal:py-0 md:space-y-0 @sm/peekable:space-y-0 @md/modal:space-y-0">
                <div class="md:w-1/4 @sm/peekable:w-1/4 @md/modal:w-1/4 md:py-3 @sm/peekable:py-3 @md/modal:py-3"><h4 class="font-normal @sm/peekable:break-all">{{$key}}</h4></div>
                <div class="break-all md:w-3/4 @sm/peekable:w-3/4 @md/modal:w-3/4 md:py-3 @sm/peekable:py-3 md/modal:py-3 lg:break-words @md/peekable:break-words @lg/modal:break-words"><p class="flex items-center">{{$value}}</p></div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endforeach
