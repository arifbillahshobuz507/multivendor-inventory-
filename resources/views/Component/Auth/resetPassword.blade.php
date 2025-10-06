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
                    <input id="cPassword" placeholder="Confirm Password" class="form-control" type="password"/>
                    <br/>
                    <button onclick="ResetPass()" class="btn w-100 bg-gradient-primary">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    async function ResetPass(){
        let password = document.getElementById('password').value;
        let cPassword = document.getElementById('cPassword').value;
        if (password.length === 0){
            errorToast("Password is required")
        }   else if (cPassword.length ===0){
            errorToast("Confirm Password is required")
        }  else if (password !== cPassword){
            errorToast("Password and Confirm is Not Match")
        } else{
            showLoader()
            let res = await axios.post('/api/reset-password',{
                password:password,
            })
            hideLoader()
            if(res.status === 200 && res.data['status'] === 'success'){
                window.location= '/login'
            } else{
                errorToast(res.data['message'])
            }
        }
    }
</script>
