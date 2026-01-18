<h1>Agent Approvals</h1>

@foreach ($agents as $agent)
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <p><strong>User:</strong> {{ $agent->user->name }}</p>
        <p><strong>Business:</strong> {{ $agent->business_name }}</p>
        <p><strong>Area:</strong> {{ $agent->operating_area }}</p>
        <p><strong>Status:</strong>
            {{ $agent->approved ? 'Approved' : 'Pending' }}
        </p>

        @if(!$agent->approved)
            <form method="POST" action="{{ route('admin.agents.approve', $agent) }}">
                @csrf
                <button>Approve</button>
            </form>

            <form method="POST" action="{{ route('admin.agents.reject', $agent) }}">
                @csrf
                <button>Reject</button>
            </form>
        @endif
    </div>
@endforeach
