@extends('front.template.header')
@section('content')
<div id="content" class="site-content ">
            <!---about--->
            <section class="about-section">
               <!--===============spacing==============-->
               <div class="pd_top_90"></div>
               <!--===============spacing==============-->
               <div class="container">


                  <article class="clearfix service type-service status-publish has-post-thumbnail hentry">
                     <div class="row no-space">
                        
                        <div class="col-xl-12">
                           

                        <section class="contact_form_box_all type_two">
                           <div class="contact_form_box_inner">
                              <div class="contact_form_shortcode" style="margin: 0 auto;">
                                 <div class="heading">
                                    <h2>Track Status</h2>
                                    <p>You can track the status of your request you've done earlier!</p>
                                 </div>
                                 <hr>

                                 <div class="_form mt-4">
                                    <div role="form" class="wpcf7">
                                         @if ($errors->any())
                                             <div class="alert alert-danger">
                                               
                                                      @foreach ($errors->all() as $error)
                                                         <span class="error-messsage">{{ $error }}</li>
                                                      @endforeach
                                                
                                             </div>
                                          @endif
                                    
                                       <form action="{{ route('trackbookingstatusbyid') }}" method="post" class="wpcf7-form init">
                                         
                                          <div class="wpcf7-form-control-wrap your-name">
                                             @csrf
                                             <label>Track ID<br>
                                                <input type="text" name="tracking_id" value="" size="40" class="form-control wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Enter your tracking ID">
                                             </label>
                                          </div>
                                          <div>
                                             <button type="submit" class="wpcf7-form-control has-spinner wpcf7-submit w-100">Submit</button>
                                          </div>
                              
                                       </form>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </section>
                           <!--===============spacing==============-->
                           <div class="pd_bottom_25"></div>
                           <!--===============spacing==============-->
                           
                        </div>
                     </div>
               <!--===============spacing==============-->
               <div class="pd_bottom_70"></div>
               <!--===============spacing==============-->
            </section>
            <!---about end--->
      </div>
@endsection