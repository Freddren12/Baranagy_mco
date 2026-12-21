@extends('layouts.app')

@section('content')
<h1>Officials' schedule — {{ \Carbon\Carbon::createFromFormat('Y-m',$month)->format('F Y') }}</h1><p><a class="btn" href="?m={{ \Carbon\Carbon::createFromFormat('Y-m',$month)->subMonth()->format('Y-m') }}">Previous</a> <a class="btn" href="?m={{ \Carbon\Carbon::createFromFormat('Y-m',$month)->addMonth()->format('Y-m') }}">Next</a></p><section class="panel"><table><tr><th>Date</th><th>Official</th><th>Availability</th><th>Note</th><th></th></tr>
@forelse($rows as $a)<tr><td>{{ $a->day }}</td><td>{{ $a->official->position }} — {{ $a->official->name }}</td><td>{{ ucfirst($a->status) }}</td><td>{{ $a->note }}</td><td>
@auth 
@if(auth()->user()->role==='official'&&(auth()->id()===$a->official_id||auth()->user()->isCaptain()))<form method="post" action="{{ route('availability.delete',$a) }}">@csrf @method('DELETE')<button>Remove</button></form>
@endif 
@endauth</td></tr>
@empty<tr><td colspan="5">No schedule posted for this month.</td></tr>
@endforelse</table></section>
@auth 
@if(auth()->user()->role==='official')<section class="panel"><h2>Set availability</h2><form method="post" action="{{ route('availability.set') }}">@csrf 
@if(auth()->user()->isCaptain())<label>Official</label><select name="official_id">
@foreach($officials as $o)<option value="{{ $o->id }}">{{ $o->position }} — {{ $o->name }}</option>
@endforeach</select>
@endif<label>Date</label><input type="date" name="day" min="{{ today()->toDateString() }}" required><label>Status</label><select name="status"><option value="available">Available</option><option value="limited">Limited hours</option><option value="unavailable">Not available</option></select><label>Note</label><input name="note"><button>Save schedule</button></form></section>
@endif 
@endauth 
@endsection

