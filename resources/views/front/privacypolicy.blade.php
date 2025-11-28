@extends('front.template.header')
@section('content')
<div id="content" class="site-content ">
            <!---about--->
            <section class="about-section">
                 <!--===============spacing==============-->
               <div class="pd_top_90"></div>
                   <!--===============spacing==============-->

                   <div class="container">

                       {!! $page->content !!}

                   </div>

            </section>
           
            
      </div>
      @endsection