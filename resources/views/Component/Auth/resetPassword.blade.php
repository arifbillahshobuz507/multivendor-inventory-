<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 center-screen">
            <div class="card animated fadeIn w-90 p-4">
                <div class="card-body">
                    <h4>SET NEW PASSWORD</h4>
                    <br/>
                    <label>New Password</label>
                    <input id="password" placeholder="New Password" class="form-control" type="password"/>
                    <br/>
                    <label>Confirm Password</label>
                    <input id="cpassword" placeholder="Confirm Password" class="form-control" type="password"/>
                    <br/>
                    <button onclick="ResetPass()" class="btn w-100 bg-gradient-primary">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function ResetPass(){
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
