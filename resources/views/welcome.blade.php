<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
     <h1>{{ $heading }}</h1>
    {{-- {!! $htmlwithcontent !!} --}}
    {{-- @if($day == 'Sun')
        {{ 'This is tuesday' }}
    @elseif($day =='Mon')
        {{ 'This is monday' }}
    @elseif($day =='Tue')
        {{ 'This is monday' }}
    @elseif($day =='Wed')
        {{ 'This is monday' }}
    @elseif($day =='Thu')
        {{ 'This is monday' }}
    @else
        {{ 'This is holiday' }}
    @endif --}}


    {{-- @switch($number)
        @case(1)
            {{ "This is $day" }}
            @break
        @case(2)
            {{ "This is $day " }}
            @break
        @case(3)
            {{ "This is $day " }}
            @break
        @case(4)
            {{ "This is $day " }}
            @break
        @case(5)
            {{ "This is $day " }}
            @break
        @case(6)
            {{ "This is $day " }}
            @break
        @case(7)
            {{ "This is $day " }}
            @break
        @default
            {{ $day }}
    @endswitch --}}
    <h2>Name of Weekdays Using For Loop</h2>
    <ul>
        @for ($i=0; $i<=6; $i++)
            <li>{{ $days[$i] }}</li>
        @endfor
    </ul>
    <h2>Name of Weekdays Using ForEach</h2>
    <ul>
        @foreach ($days as $day)
            <li>{{ $day }}</li>
        @endforeach
    </ul>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
