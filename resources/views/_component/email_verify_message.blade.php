@auth
    @if (auth()->user()->email_verified_at == null)
        <div class="alert alert-danger d-flex">
            <strong>
                <form action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <p>Please verify your email address,</p> 
                    <button type="submit" class="btn">Click Here</button>
                </form>
                
            </strong>
        </div>
    @endif
@endauth
