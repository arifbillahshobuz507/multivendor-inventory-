<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-10 center-screen">
            <div class="card animated fadeIn w-100 p-3">
                <div class="card-body">
                    <h4>Sign Up</h4>
                    <hr/>
                    <div class="container-fluid m-0 p-0">
                        <div class="row m-0 p-0">
                            <div class="col-md-4 p-2">
                                <label>Name</label>
                                <input id="title" placeholder="First Name" class="form-control" type="text"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Email Address</label>
                                <input id="email" placeholder="User Email" class="form-control" type="email"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Mobile Number</label>
                                <input id="mobile" placeholder="Mobile" class="form-control" type="mobile"/>
                            </div>
                            <div class="col-md-6 p-2">
                                <label>Password</label>
                                <input id="password" placeholder="User Password" class="form-control" type="password"/>
                            </div>
                            <div class="col-md-6 p-2">
                                <label>Confirm Password</label>
                                <input id="cPassword" placeholder="User Password" class="form-control" type="password"/>
                            </div>
                        </div>
                        <div class="row m-0 p-0">
                            <div class="col-md-12 text-center p-2">
                                <button onclick="onRegistration()" class="btn mt-3 w-50  bg-gradient-primary">Complete</button>
                            </div>
                        </div>
                        <hr/>
                        <div class="float-end mt-3">
                        <span>
                            <a class="text-center ms-3 h6" href="{{url('/login')}}">Login </a>
                            <span class="ms-1">|</span>
                            <a class="text-center ms-3 h6" href="{{url('/send-otp')}}">Forget Password</a>
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    async function onRegistration(){
        let title = document.getElementById('title').value;
        let mobaile = document.getElementById('mobile').value;
        let email = document.getElementById('email').value;
        let password = document.getElementById('password').value;
        let cPassword = document.getElementById('cPassword').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(title.length === 0){
            errorToast("Name is required")
        } else if (email.length ===0){
            errorToast("Email is required")
        }  else if (!emailPattern.test(email)){
            errorToast("Invalid email address")
        } else if (password.length ===0){
            errorToast("Password is required")
        } else if (cPassword.length ===0){
            errorToast("Confirm Password is required")
        } else if (cPassword !== password){
            errorToast("Password Not Match")
        } else{
            showLoader()
            let res = await axios.post('/api/register',{
                title:title,
                email:email,
                password:password,
                phone:mobaile,
            })
            hideLoader()
            if(res.data['code'] === 201 && res.data['status']==='success'){
                window.location.href = '/login';
            } else{
                errorToast(res.data['message'])
                if(res.data.errors) {
                    const firstError = Object.values(res.data.errors)[0][0];
                    errorToast(firstError);
                }
            }
        }
    }
</script>
