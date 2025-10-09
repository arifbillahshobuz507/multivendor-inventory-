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
            if(res.status===200 && res.data['status']==='success'){
                sessionStorage.clear();
                successToast(res.data['message'])
                window.location.href='/reset-password'
            } else {
                errorToast(res.data['message'])
            }
        }
    }
</script>
