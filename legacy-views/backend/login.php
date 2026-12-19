<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Grab Great Deals Admin Panel</title>
      <link rel="icon" type="image/png" href="<?php echo base_url()?>assets/front/images/logo/sssssssss.png?v=20261218">
      <!-- Core CSS - Include with every page -->
      <link href="<?php echo base_url()?>assets/back/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
      <link href="<?php echo base_url()?>assets/back/font-awesome/css/font-awesome.css" rel="stylesheet" />
      <link href="<?php echo base_url()?>assets/back/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
      <link href="<?php echo base_url()?>assets/back/css/style.css" rel="stylesheet" />
      <link href="<?php echo base_url()?>assets/back/css/main-style.css" rel="stylesheet" />
   </head>
   <body class="body-Login-back">
      <div class="container">
         <div class="row">
            <div class="col-md-4 col-md-offset-4 text-center logo-margin ">
               <!-- <img src="<?php echo  base_url(); ?>assets/front/images/logo/sssssssss.png" alt=""/> -->
            </div>
            <div class="col-md-4 col-md-offset-4">
               <div class=""><img alt="responsive theme logo" src="<?php echo  base_url(); ?>assets/front/images/logo/sssssssss.png" style="margin: 15px 0px -32px 113px; height: 95px;"></div>
               <div class="login-panel panel panel-default">
                  <div class="panel-heading">
                     <p class="text-success"> 
                        <?php
                           if(isset($success_message)){
                              echo $success_message;
                           }?>
                     </p>
                     <h3 class="panel-title">Sign In</h3>
                     <p class="text-danger"> 
                        <?php
                           if(isset($error_message)){
                              echo $error_message;
                        }?>
                     </p>
                  </div>
                  <div class="panel-body">
                     <form role="form" action="<?php echo base_url();?>checklogin" method="post" style="padding: inherit;">
                        <fieldset>
                           <div class="form-group">
                              <input class="form-control" placeholder="E-mail" name="user_email" type="email" value="<?php echo set_value('user_email'); ?>" autofocus>
                           </div>
                           <div class="form-group">
                              <input class="form-control" placeholder="Password" name="user_password" type="password">
                           </div>
                           <div class="checkbox">
                              <!-- <label>
                              <input name="remember" type="checkbox" value="Remember Me">Remember Me
                              </label> -->
                           </div>
                           <button class="btn btn-lg btn-success btn-block" name="remember" type="checkbox" value="Remember Me" style="background-color: #332d2d;">Login</button>
                        </fieldset>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Core Scripts - Include with every page -->
      <script src="<?php echo base_url()?>assets/back/plugins/jquery-1.10.2.js"></script>
      <script src="<?php echo base_url()?>assets/back/plugins/bootstrap/bootstrap.min.js"></script>
      <script src="<?php echo base_url()?>assets/back/plugins/metisMenu/jquery.metisMenu.js"></script>
   </body>
</html>