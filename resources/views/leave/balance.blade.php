@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>My Leave Balance</h1>
        <span>{{ $year }}</span>
    </div>

    <form method="GET">
        <div>
            <div>
                <label>Year</label>
                <input type="number" name="year" value="{{ $year }}">
            </div>
            <button type="submit"> View
            </button>
        </div>
    </form>

    @if($balances->isEmpty())
        <div>
            <p>No leave balance records for {{ $year }}.</p>
        </div>
    @else
        <div>
            <table>
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Total</th>
                        <th>Used</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($balances as $balance)
                        <tr>
                            <td>{{ $balance->leaveType->name }}</td>
                            <td>{{ $balance->total_days }}</td>
                            <td>{{ $balance->used_days }}</td>
                            <td>
                                <span>
                                    {{ $balance->remaining_days }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div>
        <h3>All Leave Types</h3>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Default Days</th>
                    <th>Paid</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaveTypes as $type)
                    @php
                        $balance = $balances->where('leave_type_id', $type->id)->first();
                    @endphp
                    <tr>
                        <td>{{ $type->name }}</td>
                        <td>{{ $type->default_days }}</td>
                        <td>
                            {{ $type->is_paid ? 'Yes' : 'No' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
