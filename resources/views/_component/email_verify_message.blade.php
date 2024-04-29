@auth
    @if (auth()->user()->email_verified_at == null)
        <div class="alert alert-danger d-flex">
            <strong>
                {{-- <p>Please verify your  email address, <a href="{{ route('verification.verify', ['id' => auth()->id(), 'hash' => sha1(auth()->user()->getEmailForVerification())]) }}">click here</a></p> --}}
                <form action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <p>Please verify your email address,</p> 
                    <button type="submit" class="btn">Click Here</button>
                </form>
                
            </strong>
        </div>
    @endif
@endauth
