@extends('layout.user')

@section('content')
      <!-- CATEGORY -->
      <section id="category">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">What We Offer</span>
               <h2 class="stitle">Browse by <span>Category</span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;">Temukan Photocard Idol atau Grup kesayangamu di Binggo Card!</p>
            </div>
            <div class="row g-3 justify-content-center">
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="0">
                  <div class="catcard active" data-filter="all">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/photocards-photo.jpg')}}" alt=""/>
                     <div class="catnm">All Items</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="70">
                  <div class="catcard" data-filter="nct">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/NCT.jpg')}}" alt=""/>
                     <div class="catnm">NCT</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="140">
                  <div class="catcard" data-filter="lngshot">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/Lngshot.jpg') }}" alt="Pizza">
                     <div class="catnm">LNGSHOT</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="210">
                  <div class="catcard" data-filter="anime">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/anime.jpg')}}" alt=""/>
                     <div class="catnm">ANIME</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="280">
                  <div class="catcard" data-filter="donghua">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/donghua.jpg')}}" alt=""/>
                     <div class="catnm">DONGHUA</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="350">
                  <div class="catcard" data-filter="gmmtv">
                     <img class="catimg" src="{{asset ('assetsUser/img/category/gmmtv.jpg')}}" alt=""/>
                     <div class="catnm">THAI</div>
                     <div class="catct">{{ $totalCard }} items</div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- ABOUT -->
      <section id="about">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-5" data-aos="fade-right">
                  <div class="astack">
                     <div class="aexp"><span class="anum">12+</span><small>Years of<br/>Excellence</small></div>
                     <div class="amain"><img src="{{asset('assetsUser/img/about1.jpg')}}" alt="Restaurant"/></div>
                     <div class="asm"><img src="{{asset('assetsUser/img/about2.jpg')}}" alt=""/></div>
                  </div>
               </div>
               <div class="col-lg-7" data-aos="fade-left">
                  <span class="slbl">Our Story</span>
                  <h2 class="stitle text-start">We Invite You to Visit<br/>Our <span>Food Restaurant</span></h2>
                  <div class="sline lft"></div>
                  <p class="sdesc mb-4">Founded in 2012, Sarab began as a small corner joint with a big dream - to serve food that brings people together. Today we're proud to serve thousands of happy customers every week with the same passion that started it all.</p>
                  <div class="mb-4">
                     <div class="fti">
                        <div class="ftico r"><i class="fas fa-leaf"></i></div>
                        <div>
                           <h6>100% Fresh Ingredients</h6>
                           <p>We source locally and sustainably. Every ingredient is hand-picked daily for maximum freshness.</p>
                        </div>
                     </div>
                     <div class="fti">
                        <div class="ftico y"><i class="fas fa-award"></i></div>
                        <div>
                           <h6>Award-Winning Recipes</h6>
                           <p>Our signature recipes have won national culinary awards 5 years in a row.</p>
                        </div>
                     </div>
                     <div class="fti">
                        <div class="ftico g"><i class="fas fa-shipping-fast"></i></div>
                        <div>
                           <h6>Lightning-Fast Delivery</h6>
                           <p>Order online and get hot, fresh food at your door in under 25 minutes, guaranteed.</p>
                        </div>
                     </div>
                  </div>
                  <a href="#menu" class="btn-red"><i class="fas fa-book-open"></i>View Full Menu</a>
               </div>
            </div>
         </div>
      </section>
      <!-- ============================================================
         MENU � FIX 3 (filter works) + FIX 4 (plus opens popup)
         ============================================================ -->
      <section id="menu">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">What's Card?</span>
               <h2 class="stitle">Our Colection <span>Card</span></h2>
               <div class="sline"></div>
            </div>
            <!-- FIX 3 � filter buttons -->
            <div class="text-center mb-4" data-aos="fade-up">
               <button class="filtbtn active" data-f="all">All</button>
               <button class="filtbtn" data-f="nct">NCT</button>
               <button class="filtbtn" data-f="lngshot">LNGSHOT</button>
               <button class="filtbtn" data-f="anime">ANIME</button>
               <button class="filtbtn" data-f="donghua">DONGHUA</button>
               <button class="filtbtn" data-f="thai">THAI</button>
            </div>
            <div class="row g-4" id="mgrid">
               <!-- CARD 1: NCT -->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="burgers" data-aos="fade-up">
                  <div class="mcard"
                     data-img="{{asset ('assetUser/img/cards/Taeyong_Shalala.jpg')}}"
                     data-title="NCT"
                     data-cat="Burgers"
                     data-price="$14.99" data-old="$18.99"
                     data-rating="4.9" data-reviews="128"
                     data-cal="620" data-time="12">
                     <div class="mimg">
                        <img src="{{asset('assetsUser/img/cards/Taeyong_Shalala.jpg')}}" alt="Taeyong"/>
                        <div class="mbdg hot"><i class="fas fa-star"></i> Hot</div>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">NCT</div>
                        <div class="mtit">Taeyong Shalala </div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$14.99 <small>$18.99</small></div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(128)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- CARD 2: LNGSHOT -->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="pizza" data-aos="fade-up" data-aos-delay="80">
                  <div class="mcard"
                     data-img="img/menu/2.jpg"
                     data-title="Margherita Royale"
                     data-cat="Pizza"
                     data-price="$19.99" data-old="$24.99"
                     data-rating="4.8" data-reviews="95"
                     data-cal="480" data-time="18"
                     data-desc="San Marzano tomatoes, fresh buffalo mozzarella, fragrant basil leaves, drizzled with Italian truffle oil on a hand-stretched sourdough base."
                     data-tags="Vegetarian,New,Italian">
                     <div class="mimg">
                        <img src="{{asset ('assetsUser/img/cards/ryul.jpg')}}" alt="Pizza"/>
                        <div class="mbdg new"><i class="fas fa-star"></i> New</div>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">LNGSHOT</div>
                        <div class="mtit">KIM RYUL</div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$19.99 <small>$24.99</small></div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(95)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- CARD 3: NCT -->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="chicken" data-aos="fade-up" data-aos-delay="160">
                  <div class="mcard"
                     data-img="img/menu/3.jpg"
                     data-title="Nashville Hot Chicken"
                     data-cat="Chicken"
                     data-price="$12.99" data-old="$16.99"
                     data-rating="5.0" data-reviews="210"
                     data-cal="710" data-time="15"
                     data-desc="Extra-crispy fried chicken tossed in our signature fiery Nashville spice blend, served with honey drizzle and house pickles on a toasted brioche bun."
                     data-tags="Spicy,Bestseller,Crispy">
                     <div class="mimg">
                        <img src="{{asset('assetsUser/img/cards/jaehyun_j.jpg')}}" alt="Chicken"/>
                        <div class="mbdg"><i class="fas fa-star"></i> Best Seller</div>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">NCT</div>
                        <div class="mtit">Jaehyun J</div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$12.99 <small>$16.99</small></div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(210)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- CARD 4: ANIME GOJO-->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="wraps" data-aos="fade-up">
                  <div class="mcard"
                     data-img="img/menu/4.jpg"
                     data-title="Loaded Fajita Wrap"
                     data-cat="Wraps"
                     data-price="$10.99" data-old=""
                     data-rating="4.5" data-reviews="74"
                     data-cal="520" data-time="10"
                     data-desc="Grilled chicken strips, saut�ed bell peppers and onions, sour cream, fresh guacamole and salsa wrapped in a warm flour tortilla with melted cheddar."
                     data-tags="Grilled,Fresh,Mexican">
                     <div class="mimg">
                        <img src="{{asset('assetsUser/img/cards/Satoru_Gojo.jpg')}}" alt="Wrap"/>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">ANIME</div>
                        <div class="mtit">Satoru Gojo</div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$10.99</div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(74)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- CARD 5: ANIME GETO -->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="desserts" data-aos="fade-up" data-aos-delay="80">
                  <div class="mcard"
                     data-img="img/menu/5.jpg"
                     data-title="Nutella Lava Cake"
                     data-cat="Desserts"
                     data-price="$8.99" data-old="$11.99"
                     data-rating="4.9" data-reviews="56"
                     data-cal="390" data-time="8"
                     data-desc="Warm molten chocolate cake with a gooey Nutella center, served alongside Madagascar vanilla bean ice cream with salted caramel drizzle and fresh berries."
                     data-tags="Sweet,New,Chocolate">
                     <div class="mimg">
                        <img src="{{asset('assetsUser/img/cards/Suguru_Geto.jpg')}}" alt="Lava Cake"/>
                        <div class="mbdg new"><i class="fas fa-star"></i> New</div>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">ANIME</div>
                        <div class="mtit">Suguru Geto</div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$8.99 <small>$11.99</small></div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(56)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- CARD 6: Pasta -->
               <div class="col-sm-6 col-lg-4 mwrap" data-c="pasta" data-aos="fade-up" data-aos-delay="160">
                  <div class="mcard"
                     data-img="img/menu/6.jpg"
                     data-title="Truffle Mushroom Pasta"
                     data-cat="Pasta"
                     data-price="$16.99" data-old=""
                     data-rating="4.9" data-reviews="88"
                     data-cal="560" data-time="20"
                     data-desc="Al dente tagliatelle tossed with mixed wild mushrooms, freshly shaved black truffle, aged parmesan, fresh thyme and a touch of cream in garlic butter."
                     data-tags="Vegetarian,Chef's Pick,Italian">
                     <div class="mimg">
                        <img src="{{asset('assetsUser/img/cards/nyul.jpg')}}" alt="Pasta"/>
                        <div class="mbdg hot">Cust's Pick</div>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat">LNGSHOT</div>
                        <div class="mtit">Kwon Ohyul</div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice">$16.99</div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(88)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- end #mgrid -->
            <div class="text-center mt-5"><a href="#" class="btn-red"><i class="fas fa-th-large"></i>View Full Menu</a></div>
         </div>
      </section>
      <!-- ============================================================
         FIX 4 � MENU DETAIL POPUP MODAL
         ============================================================ -->
      <div id="menuPop">
         <div class="mpbox">
            <button class="mpclose" id="mpClose"><i class="fas fa-times"></i></button>
            <div class="mpimg"><img id="mpImg" src="" alt=""/></div>
            <div class="mpbody">
               <div id="mpCat"></div>
               <div id="mpTitle"></div>
               <div id="mpStars"></div>
               <div id="mpDesc"></div>
               <div id="mpPrice"></div>
               <div class="mpmeta" id="mpMeta"></div>
               <div class="mpqty">
                  <button class="mpqbtn" id="mpMinus">-</button>
                  <span class="mpqnum" id="mpQnum">1</span>
                  <button class="mpqbtn" id="mpPlus">+</button>
                  <span style="font-size:.82rem;color:#aaa;margin-left:9px;">portion</span>
               </div>
               <div class="mptags" id="mpTags"></div>
               <button class="mpaddcart" id="mpAddCart"><i class="fas fa-shopping-cart"></i>Add to Cart</button>
            </div>
         </div>
    </div>
          <section id="gallery">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Photocard Showcase</span>
               <h2 class="stitle">Let's See Our <span>Photo Card</span></h2>
               <div class="sline"></div>
            </div>
            <div class="ggrid" data-aos="fade-up">
               <div class="gitem"
                  data-gi="0"
                  data-gimg="img/portfolio/work1.jpg"
                  data-gtitle="Gourmet Burgers"
                  data-gdesc="Our award-winning smash burgers, hand-crafted with 100% premium beef, aged cheddar and house-made sauces.">
                  <img src="{{asset('assetsUser/img/portfolio/ty_cherry_bomb.jpg')}}" alt="Burgers"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i>Cherry Bomb</span></div>
               </div>
               <div class="gitem"
                  data-gi="1"
                  data-gimg="img/portfolio/work2.jpg"
                  data-gtitle="Wood-Fired Pizza"
                  data-gdesc="Authentic Neapolitan-style pizzas fired at 900deg F in our wood-burning stone oven for the perfect char.">
                  <img src="{{asset('assetsUser/img/portfolio/PC009-Jung Jaehyun.jpg')}}" alt="Pizza"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i>Cherry Bomb</span></div>
               </div>
               <div class="gitem"
                  data-gi="2"
                  data-gimg="img/portfolio/work3.jpg"
                  data-gtitle="Crispy Fried Chicken"
                  data-gdesc="Double-brined, hand-battered chicken fried to golden perfection using our 15-spice secret blend.">
                  <img src="{{asset('assetsUser/img/portfolio/xie_lian.jpg')}}" alt="donghua"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i>TGCF</span></div>
               </div>
               <div class="gitem"
                  data-gi="3"
                  data-gimg="img/portfolio/work4.jpg"
                  data-gtitle="Sweet Desserts"
                  data-gdesc="Handcrafted desserts - from molten lava cakes to artisan ice cream sundaes and seasonal pastries.">
                  <img src="{{asset('assetsUser/img/portfolio/satosugu.jpg')}}" alt="Desserts"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i>Jujutsu Kaisen</span></div>
               </div>
               <div class="gitem"
                  data-gi="4"
                  data-gimg="img/portfolio/work5.jpg"
                  data-gtitle="Fresh Wraps &amp; Rolls"
                  data-gdesc="Loaded fresh wraps packed with grilled proteins, crunchy vegetables and our house-made sauces.">
                  <img src="{{asset ('assetsUser/img/portfolio/nani.jpg')}}" alt="Wraps"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i>Nani Hirunkit</span></div>
               </div>
            </div>
         </div>
      </section>
      <!-- FIX 7 � GALLERY POPUP -->
      <div id="galPop">
         <div class="gpbox">
            <button class="gpclose" id="gpClose"><i class="fas fa-times"></i></button>
            <img id="gpImg" src="" alt=""/>
            <div class="gpcap">
               <h5 id="gpTitle"></h5>
               <p id="gpDesc"></p>
            </div>
            <div class="gpnav">
               <button id="gpPrev"><i class="fas fa-chevron-left me-1"></i>Prev</button>
               <button id="gpNext">Next <i class="fas fa-chevron-right ms-1"></i></button>
            </div>
         </div>
      </div>

      <!-- HOURS -->
      <section id="hours">
         <div class="hrsbg"></div>
         <div class="container" style="position:relative;z-index:2;">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl" style="color:#a5d6bc;">Opening Hours</span>
               <h2 class="stitle" style="color:#fff;">We're Open <span style="color:var(--secondary);">For You</span></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4 align-items-start">
               <div class="col-lg-5" data-aos="fade-right">
                  <div class="hrscard">
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i>Monday - Tuesday</span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot off"></div>
                           <span class="hrstime" style="color:#ff6b6b;">Closed</span>
                        </div>
                     </div>
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i>Wednesday - Thursday</span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot on"></div>
                           <span class="hrstime">09:00 AM - 10:00 PM</span>
                        </div>
                     </div>
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i>Friday</span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot on"></div>
                           <span class="hrstime">09:00 AM - 11:00 PM</span>
                        </div>
                     </div>
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i>Saturday</span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot on"></div>
                           <span class="hrstime">10:00 AM - 11:30 PM</span>
                        </div>
                     </div>
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i>Sunday</span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot on"></div>
                           <span class="hrstime">11:00 AM - 09:00 PM</span>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3" data-aos="zoom-in">
                  <div class="hrscta">
                     <i class="fas fa-store fa-2x mb-3" style="color:rgba(255,255,255,.8);"></i>
                     <h4>Our Booth</h4>
                     <p>Yuk intip booth kita di setiap pameran!</p>
                     <a href="#menu" class="btnw">Check Now!</a>
                  </div>
               </div>
               <div class="col-lg-4" data-aos="fade-left">
                  <div class="hrscard">
                     <h5 style="color:#fff;margin-bottom:18px;font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:700;"><i class="fas fa-map-marker-alt me-2" style="color:var(--secondary);"></i>Find Us</h5>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-location-dot me-2" style="color:var(--secondary);"></i>Address</span><span class="hrstime" style="font-size:.8rem;">42 Flavor Street, NY</span></div>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-phone me-2" style="color:var(--secondary);"></i>Phone</span><span class="hrstime" style="font-size:.8rem;">+1 (800) 123-4567</span></div>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-envelope me-2" style="color:var(--secondary);"></i>Email</span><span class="hrstime" style="font-size:.8rem;">hello@sarabfood.com</span></div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- TESTIMONIALS -->
      <section id="testimonials">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">What People Say</span>
               <h2 class="stitle">Our Customers <span>Feedback</span></h2>
               <div class="sline"></div>
            </div>
            <div class="swiper tesSwiper" data-aos="fade-up">
               <div class="swiper-wrapper">
                  <div class="swiper-slide">
                     <div class="tescard">
                        <div class="tesq">"</div>
                        <div class="tess"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testxt">ADUHHH KAKANYA GERCEP BANGET SUKAKKK.</p>
                        <div class="tesauth">
                           <img src="{{asset('assetsUser/img/testimonial/1.jpg')}}" alt=""/>
                           <div>
                              <div class="tesnm">Monica Wilber</div>
                              <div class="tesrl">Regular Customer</div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="tescard">
                        <div class="tesq">"</div>
                        <div class="tess"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testxt">JUJUR GERCEP, PLIS BELI DISINI OMGGGG</p>
                        <div class="tesauth">
                           <img src="{{asset('assetsUser/img/testimonial/2.jpg')}}" alt=""/>
                           <div>
                              <div class="tesnm">Cameron Fox</div>
                              <div class="tesrl">Photocard Hunter</div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="tescard">
                        <div class="tesq">"</div>
                        <div class="tess"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testxt">Udah Repeat order disini gatau dah berapa kali, worth to try bangettt</p>
                        <div class="tesauth">
                           <img src="{{asset('assetsUser/img/testimonial/3.jpg')}}" alt=""/>
                           <div>
                              <div class="tesnm">Priya Sharma</div>
                              <div class="tesrl">Donghua Enthusiast</div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="tescard">
                        <div class="tesq">"</div>
                        <div class="tess"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testxt">Ak beli bulan januari trs nyampe bulan Februari omg cepet bgt padahal harusnya bisa sampe 3 bulan di toko lain</p>
                        <div class="tesauth">
                           <img src="{{asset('assetsUser/img/testimonial/4.jpg')}}" alt=""/>
                           <div>
                              <div class="tesnm">David Park</div>
                              <div class="tesrl">Anime Holic</div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="swiper-pagination mt-4" style="position:static;"></div>
            </div>
         </div>
      </section>
	  
      <!-- ============================================================
         FIX 6 � CONTACT FORM
         ============================================================ -->
      <section id="contact-section">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl">Get In Touch</span>
               <h2 class="stitle">Contact <span>Us</span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;">Have a question, feedback, or want to plan a special event? We'd love to hear from you.</p>
            </div>
            <div class="row g-4">
               <div class="col-lg-4" data-aos="fade-right">
                  <div class="ctdark">
                     <h4>Let's Talk</h4>
                     <p class="ctsub">We typically respond within 2 hours during business hours.</p>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="ctinfo"><strong>Address</strong><span>42 Flavor Street, Manhattan,<br/>New York, NY 10001</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-phone-alt"></i></div>
                        <div class="ctinfo"><strong>Phone</strong><span>+1 (800) 123-4567</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-envelope"></i></div>
                        <div class="ctinfo"><strong>Email</strong><span>hello@sarabfood.com</span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-clock"></i></div>
                        <div class="ctinfo"><strong>Working Hours</strong><span>Wed - Sun: 9 AM - 11 PM</span></div>
                     </div>
                     <div class="ctsocrow">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8" data-aos="fade-left">
                  <div class="fcard">
                     <div class="row g-3">
                        <div class="col-sm-6"><label class="flbl">Your Name *</label><input type="text" class="fctrl" placeholder="John Doe"/></div>
                        <div class="col-sm-6"><label class="flbl">Email Address *</label><input type="email" class="fctrl" placeholder="you@email.com"/></div>
                        <div class="col-sm-6"><label class="flbl">Phone Number</label><input type="tel" class="fctrl" placeholder="+1 (800) 000-0000"/></div>
                        <div class="col-sm-6">
                           <label class="flbl">Subject *</label>
                           <select class="fctrl">
                              <option>General Inquiry</option>
                              <option>Catering &amp; Events</option>
                              <option>Feedback</option>
                              <option>Partnership</option>
                              <option>Media &amp; Press</option>
                           </select>
                        </div>
                        <div class="col-12"><label class="flbl">Message *</label><textarea class="fctrl" rows="5" placeholder="Write your message here..."></textarea></div>
                        <div class="col-12"><button class="btn-red" id="ctcBtn"><i class="fas fa-paper-plane"></i>Send Message</button></div>
                     </div>
                     <div class="sucmsg" id="ctcOk">
                        <i class="fas fa-check-circle"></i>
                        <p>Message sent! We'll reply within 2 hours.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
    
	<!-- jQuery -->
    <script src="{{ asset('assetsUser/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assetsUser/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsUser/js/aos.js') }}"></script>
    <script src="{{ asset('assetsUser/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assetsUser/js/main.js') }}"></script>

   </body>
</html>

@endsection