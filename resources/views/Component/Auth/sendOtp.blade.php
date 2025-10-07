<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 center-screen">
            <div class="card animated fadeIn w-90  p-4">
                <div class="card-body">
                    <h4>EMAIL ADDRESS</h4>
                    <br/>
                    <label>Your email address</label>
                    <input id="email" placeholder="User Email" class="form-control" type="email"/>
                    <br/>
                    <button onclick="SentOTP()"  class="btn w-100 float-end bg-gradient-primary">Next</button>
                </div>
                    <hr/>
                    <div class="float-end text-end mt-3">
                        <span>
                            <a class="text-center ms-3 h6" href="{{url('/login')}}">Sign In</a>
                            <span class="ms-1">|</span>
                            <a class="text-center ms-3 h6" href="{{url('/register')}}">Sign Up </a>
                        </span>
                    </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function SentOTP(){
        let email=document.getElementById('email').value;
        if(email.length===0){
            errorToast("Email is required")
        } else {
            showLoader()
            let res = await axios.post('/api/send-otp',{
                email: email
            })
            hideLoader()
            if(res.data['code'] === 200 && res.data['status'] === 'success'){
                sessionStorage.setItem('email',email)
                successToast(res.data['message'])
                window.location.href = '/verify-otp';
            } else {
                errorToast(res.data['message'])
            }
        }
    }
</script>
