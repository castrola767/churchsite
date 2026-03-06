<?php
$pageTitle = 'Contact Us – Community Fellowship Church Kanyariri';
$activeNav = 'contact';
require 'includes/header.php';

$contactDetails = [
  ['📞','Phone','<a href="tel:+2547">+254 7...</a><br><small style="color:#aaa;">(Update with full number)</small>'],
  ['✉️','Email','<a href="mailto:cfckanyariri12@gmail.com">cfckanyariri12@gmail.com</a>'],
  ['📮','Postal Address','P.O Box 39149–00623'],
  ['📍','Location','Muthure, along the Western By-Pass<br>Opposite Muthure Foot Bridge<br>Kanyariri, Kenya'],
  ['📘','Facebook','<a href="https://www.facebook.com/CommunityFellowshipChurch" target="_blank">CommunityFellowshipChurch</a>'],
];

$serviceTimes = [
  ['Sunday Morning Service','8:00 AM'],
  ['Sunday Main Worship','10:00 AM'],
  ['Wednesday Bible Study','6:30 PM'],
];

$topics = [
  'Planning a Visit',
  'Prayer Request',
  'Salvation & New Believer',
  'Getting Involved / Ministry',
  'Membership Info',
  'Counseling / Support',
  'General Question',
];

$visitSteps = [
  'Arrive a few minutes early',
  'Our Welcome Team will receive you',
  'Children can join KidsFellowship',
  'Find a seat — worship begins!',
];
?>

<style>
  .contact-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:4rem;align-items:start;}
  .info-card{background:var(--offwhite);border-radius:16px;padding:1.35rem;display:flex;align-items:flex-start;gap:1rem;margin-bottom:.9rem;}
  .info-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,var(--blue),var(--purple));display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;}
  .info-card h4{font-weight:700;margin-bottom:.25rem;font-size:.92rem;color:var(--navy);}
  .info-card p{font-size:.86rem;color:var(--muted);line-height:1.6;}
  .info-card a{color:var(--blue);text-decoration:none;}
  .info-card a:hover{text-decoration:underline;}
  .st-box{background:linear-gradient(135deg,var(--navy),#3a1060);border-radius:18px;padding:1.8rem;color:white;margin-top:1.5rem;}
  .st-box h4{font-family:'Playfair Display',serif;font-size:1.05rem;margin-bottom:1rem;}
  .st-row{display:flex;justify-content:space-between;padding:.52rem 0;border-bottom:1px solid rgba(255,255,255,.1);font-size:.88rem;}
  .st-row:last-child{border-bottom:none;}
  .st-row .day{color:rgba(255,255,255,.68);}
  .st-row .time{color:var(--light);font-weight:600;}
  .cf-form{background:white;border-radius:22px;padding:2.5rem;box-shadow:0 8px 36px rgba(0,0,0,.08);}
  .cf-form h3{font-family:'Playfair Display',serif;font-size:1.45rem;margin-bottom:.4rem;}
  .cf-form .sub{font-size:.88rem;color:var(--muted);margin-bottom:1.8rem;}
  .map-placeholder{background:linear-gradient(135deg,var(--offwhite),var(--light));border-radius:18px;height:340px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:.8rem;margin-top:2rem;border:2px dashed rgba(19,127,235,.2);}
  .map-placeholder p{color:var(--blue);font-weight:600;}
  .map-placeholder small{color:#999;font-size:.82rem;}
  .visit-banner{background:linear-gradient(135deg,var(--navy),#3a1060);color:white;text-align:center;border-radius:22px;padding:2.8rem;max-width:800px;margin:0 auto;}
  .visit-banner h3{font-family:'Playfair Display',serif;font-size:1.9rem;margin-bottom:.8rem;}
  .visit-banner h3 em{font-style:normal;color:var(--light);}
  .visit-banner p{color:rgba(255,255,255,.72);max-width:460px;margin:0 auto 1.8rem;line-height:1.85;}
  .vsteps{display:flex;gap:1.8rem;justify-content:center;flex-wrap:wrap;margin-bottom:1.8rem;}
  .vstep{display:flex;align-items:center;gap:.6rem;font-size:.88rem;color:rgba(255,255,255,.78);}
  .vstep-num{width:27px;height:27px;border-radius:50%;background:var(--light);color:var(--navy);font-weight:700;font-size:.8rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
  @media(max-width:900px){.contact-grid{grid-template-columns:1fr;}}
  @media(max-width:600px){.vsteps{flex-direction:column;align-items:center;}}
</style>

<div class="page-hero">
  <div class="page-hero-content">
    <div class="page-badge">✦ We're Here For You ✦</div>
    <h1>Get In <em>Touch</em></h1>
    <p>We'd love to hear from you — whether you have a question, need prayer, or are ready to visit us in Kanyariri.</p>
  </div>
</div>

<!-- CONTACT MAIN -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner contact-grid">
    <div>
      <span class="section-label">Reach Us</span>
      <h2 class="section-title">We'd Love to <em>Connect</em></h2>
      <p style="color:var(--muted);line-height:1.85;margin-bottom:1.8rem;">Our doors are always open. Reach out and we'll get back to you as soon as we can.</p>
      <?php foreach($contactDetails as $cd):?>
      <div class="info-card">
        <div class="info-icon"><?php echo $cd[0];?></div>
        <div><h4><?php echo $cd[1];?></h4><p><?php echo $cd[2];?></p></div>
      </div>
      <?php endforeach;?>
      <div class="st-box">
        <h4>🗓️ Weekly Service Times</h4>
        <?php foreach($serviceTimes as $st):?>
        <div class="st-row">
          <span class="day"><?php echo $st[0];?></span>
          <span class="time"><?php echo $st[1];?></span>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <div class="cf-form">
      <h3>Send Us a Message</h3>
      <p class="sub">Fill in the form and we'll get back to you as soon as possible.</p>
      <form id="contactForm">
        <div class="form-row">
          <div class="form-group"><label>First Name</label><input type="text" placeholder="John" required/></div>
          <div class="form-group"><label>Last Name</label><input type="text" placeholder="Doe" required/></div>
        </div>
        <div class="form-group"><label>Email Address</label><input type="email" placeholder="john@example.com" required/></div>
        <div class="form-group"><label>Phone (Optional)</label><input type="tel" placeholder="+254 7..."/></div>
        <div class="form-group">
          <label>I'm Interested In</label>
          <select>
            <?php foreach($topics as $t):?>
            <option><?php echo $t;?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="form-group"><label>Message</label><textarea placeholder="Write your message here..." required></textarea></div>
        <button type="submit" class="submit-btn">Send Message ✉️</button>
      </form>
      <div class="success-msg" id="contactSuccess"></div>
    </div>
  </div>
</section>

<!-- MAP -->
<section style="background:white;padding:5rem 5%;">
  <div class="inner">
    <span class="section-label">Find Us</span>
    <h2 class="section-title">Our <em>Location</em></h2>
    <p style="color:var(--muted);">We are in Muthure along the Western By-Pass, opposite Muthure Foot Bridge, Kanyariri.</p>
    <div class="map-placeholder">
      <div style="font-size:3rem;">📍</div>
      <p>Muthure, Western By-Pass, Kanyariri, Kenya</p>
      <small>Paste your Google Maps &lt;iframe&gt; embed here</small>
      <a href="https://maps.google.com/?q=Muthure+Kanyariri+Kenya" target="_blank" class="btn-primary" style="margin-top:.5rem;">Get Directions →</a>
    </div>
  </div>
</section>

<!-- VISIT BANNER -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner">
    <div class="visit-banner">
      <h3>Ready to <em>Visit Us?</em></h3>
      <p>We make every first-time visitor feel right at home. Here's what to expect on Sunday.</p>
      <div class="vsteps">
        <?php foreach($visitSteps as $i => $step):?>
        <div class="vstep">
          <div class="vstep-num"><?php echo $i+1;?></div>
          <span><?php echo $step;?></span>
        </div>
        <?php endforeach;?>
      </div>
      <a href="mailto:cfckanyariri12@gmail.com" class="btn-primary">Email Us Before You Come</a>
    </div>
  </div>
</section>

<?php require 'includes/footer.php';?>
