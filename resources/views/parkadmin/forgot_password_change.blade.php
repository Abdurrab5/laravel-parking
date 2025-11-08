 

<body class="animsition">

 <!-- Cart view section -->
 <section>
   <div class="container">
     <div class="row">
       <div class="col-md-12">
        <div>         
            <div class="row">
          
              <div class="col-md-6">
                <div  >                 
                 <h4>Change Password</h4>
                 <form   class="aa-login-form" id="frmUpdatePassword">
                     @csrf 
                    <label for="">Password<span>*</span></label>
                    <input type="password" placeholder="Password" name="password" required>
                    <div id="password_error" class="field_error"></div> 

                    
                    <button type="submit" class="btn btn-primary" id="btnUpdatePassword">Update Password</button>    
                                  
                  </form>
                </div>
                <div id="thank_you_msg" class="field_error"></div>
              </div>
            </div>          
         </div>
       </div>
     </div>
   </div>

   
 </section>
 <!-- / Cart view section -->


 
