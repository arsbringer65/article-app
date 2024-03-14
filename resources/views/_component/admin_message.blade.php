@auth()
    @if (auth()->user()->role_id == 2)
        <div class="alert alert-danger"><strong>
                <p>You are currently login as Administrator</p>
            </strong></div>
    @endif
@endauth
