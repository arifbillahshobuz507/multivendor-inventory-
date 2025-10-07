<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 center-screen">
            <div class="card animated fadeIn w-90  p-4">
                <div class="card-body">
                    <h4>ENTER OTP CODE</h4>
                    <br/>
                    <label>4 Digit Code Here</label>
                    <input id="otp" placeholder="Code" class="form-control" type="text"/>
                    <br/>
                    <button onclick="VerifyOtp()"  class="btn w-100 float-end bg-gradient-primary">Next</button>
                </div>
                <hr/>
                <div class="float-end text-end mt-3">
                        <span>
                            <a class="text-center ms-3 h6" href="{{url('/send-otp')}}">Try agen</a>
                        </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function VerifyOtp(){
        let otp = document.getElementById('otp').value;
        if(otp.length === 0){
            errorToast("Otp is required")
        }else {
            showLoader()
            let res = await axios.post('/api/verify-otp',{
                otp: otp,
                email: sessionStorage.getItem('email')
            })
            hideLoader()
            if(res.data['code'] === 200 && res.data['status']==='success'){
                successToast(res.data['message'])
                window.location.href='/api/resetPassword'
            } else {
                errorToast(res.data['message'])
            }
        }
    }
</script>
