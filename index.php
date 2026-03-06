<?php
$pageTitle = 'Community Fellowship Church Kanyariri – Proclaiming the Full Gospel';
$activeNav = 'home';
require 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-orb orb1"></div>
  <div class="hero-orb orb2"></div>
  <div class="hero-content">
    <div class="hero-badge">✦ Welcome to CFC Kanyariri ✦</div>
    <h1>Proclaiming the <em>Full Gospel</em><br>of Jesus Christ</h1>
    <div class="hero-motto">
      "Just say a word and my servant will be healed."
      <cite>Matthew 8:8b</cite>
    </div>
    <p>A community that believes in the community of Acts — extending the love of Christ to all, and sending disciples to the nations.</p>
    <div class="hero-btns">
      <a href="about.php" class="btn-primary">Who We Are</a>
      <a href="salvation.php" class="btn-secondary">Know Salvation</a>
    </div>
  </div>
  <div class="scroll-hint">SCROLL</div>
</section>

<!-- WHO WE ARE SNAPSHOT -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner" style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">
    <div>
      <span class="section-label">Who We Are</span>
      <h2 class="section-title">A Community <em>Rooted</em> in Acts</h2>
      <p style="color:var(--muted);line-height:1.9;margin-bottom:1.2rem;">We are a community that believes in the community in the Book of Acts. We seek to extend the love of Christ to all, believe in the Full Gospel of Jesus Christ, and exist to proclaim it.</p>
      <p style="color:var(--muted);line-height:1.9;margin-bottom:2rem;">We are located in Muthure along the Western By-Pass, opposite Muthure Foot Bridge, Kanyariri.</p>
      <a href="about.php" class="btn-primary">Learn More About Us</a>
    </div>
    <div>
      <?php
      $values = [
        ['🙏','Prayer','Prayer is central to who we are — our first response to every need.'],
        ['📖','The Word','Faithful engagement in Holy Scriptures shapes our relationship with God.'],
        ['🤝','Community','Care, compassion, and empowerment for every member and neighbour.'],
        ['✝️','Servant Leadership','We lead by serving, following the example of Jesus Christ.'],
      ];
      foreach($values as $v): ?>
      <div style="display:flex;gap:1rem;align-items:flex-start;padding:.95rem 0;border-bottom:1px solid var(--border);">
        <div style="width:42px;height:42px;border-radius:10px;flex-shrink:0;background:linear-gradient(135deg,var(--blue),var(--purple));display:flex;align-items:center;justify-content:center;font-size:1.1rem;"><?php echo $v[0];?></div>
        <div>
          <h4 style="font-weight:700;margin-bottom:.25rem;font-size:.95rem;"><?php echo $v[1];?></h4>
          <p style="font-size:.88rem;color:var(--muted);line-height:1.55;"><?php echo $v[2];?></p>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- VISION & MISSION -->
<section style="background:white;padding:5rem 5%;">
  <div class="inner">
    <div style="text-align:center;margin-bottom:3rem;">
      <span class="section-label">Our Direction</span>
      <h2 class="section-title">Vision &amp; <em>Mission</em></h2>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
      <div style="background:linear-gradient(135deg,var(--navy),#0d2d5c);border-radius:22px;padding:2.5rem;color:white;">
        <div style="font-size:2.2rem;margin-bottom:1rem;">👁️</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:1rem;color:var(--light);">Our Vision</h3>
        <p style="color:rgba(255,255,255,.78);line-height:1.85;">To become a community of believers that's transformed by the Word of God through the power of the Holy Spirit and growing in the grace and knowledge of Jesus Christ.</p>
      </div>
      <div style="background:linear-gradient(135deg,#3a1060,var(--navy));border-radius:22px;padding:2.5rem;color:white;">
        <div style="font-size:2.2rem;margin-bottom:1rem;">🎯</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:1rem;color:var(--light);">Our Mission</h3>
        <p style="color:rgba(255,255,255,.78);line-height:1.85;">To proclaim the Full Gospel of Jesus Christ, prepare, equip, and send quality disciples to neighboring areas and the nations — that all may be saved and become His disciples too.</p>
      </div>
    </div>
  </div>
</section>

<!-- SCRIPTURE MOTTO -->
<section style="padding:3rem 5%;background:var(--offwhite);">
  <div class="inner">
    <div class="scripture-banner">
      <blockquote>"Just say a word and my servant will be healed."</blockquote>
      <cite>— Matthew 8:8b &nbsp;|&nbsp; Our Church Motto</cite>
    </div>
  </div>
</section>

<!-- SERVICE TIMES -->
<section style="background:white;padding:5rem 5%;">
  <div class="inner">
    <div style="text-align:center;margin-bottom:3.5rem;">
      <span class="section-label">Join Us</span>
      <h2 class="section-title">Service <em>Times</em></h2>
      <p class="section-sub" style="margin:0 auto;">We'd love to see you. Come as you are — there's always a seat for you at CFC Kanyariri.</p>
    </div>
    <div class="services-grid">
      <?php
      $services = [
        ['In-Person','SUNDAY','Morning Service','8:00 AM','Join us for praise, worship, and the preaching of the Full Gospel every Sunday morning.', false],
        ['⭐ Main Service','SUNDAY','Main Worship','10:00 AM','Our main celebration gathering with full worship, children\'s ministry, and a Word from the Lord.', true],
        ['Midweek','WEDNESDAY','Bible Study','6:30 PM','Dive deeper into the Scriptures. A relaxed, interactive setting for growing disciples.', false],
      ];
      foreach($services as $s):
        $cls = $s[5] ? ' featured' : '';
      ?>
      <div class="service-card<?php echo $cls;?>">
        <div class="service-tag"><?php echo $s[0];?></div>
        <div class="service-day"><?php echo $s[1];?></div>
        <div class="service-name"><?php echo $s[2];?></div>
        <div class="service-time"><?php echo $s[3];?></div>
        <div class="service-desc"><?php echo $s[4];?></div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- SALVATION CTA -->
<section style="background:linear-gradient(135deg,var(--navy) 0%,#0d2d5c 50%,#3a1060 100%);padding:5rem 5%;text-align:center;">
  <div class="inner">
    <span class="section-label" style="color:var(--light);">The Good News</span>
    <h2 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);color:white;margin-bottom:1rem;">Do You Know <em style="color:var(--light);">Jesus</em>?</h2>
    <p style="color:rgba(255,255,255,.72);max-width:540px;margin:0 auto 2rem;line-height:1.85;">Salvation is the greatest gift God has ever given. If you've never given your life to Christ — or you want to recommit — today is the day of salvation.</p>
    <a href="salvation.php" class="btn-primary" style="margin-right:.5rem;">Learn About Salvation</a>
    <a href="contact.php" class="btn-secondary">Talk To Us</a>
  </div>
</section>

<!-- UPCOMING EVENTS -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:2.5rem;flex-wrap:wrap;gap:1rem;">
      <div>
        <span class="section-label">Calendar</span>
        <h2 class="section-title">Upcoming <em>Events</em></h2>
      </div>
      <a href="events.php" class="btn-primary" style="font-size:.88rem;padding:.65rem 1.4rem;">Full Calendar →</a>
    </div>
    <div class="events-list">
      <?php
      $events = [
        ['MAR','9','Sunday Service','Join us for our regular Sunday morning worship service.','8:00 AM'],
        ['MAR','12','Midweek Bible Study','In-depth study of the Scriptures — all welcome.','6:30 PM'],
        ['MAR','22','Community Outreach','Extending the love of Christ to our neighbourhood.','10:00 AM'],
        ['APR','5','Easter Celebration','Celebrating the resurrection of our Lord Jesus Christ!','8:00 AM & 10:00 AM'],
      ];
      foreach($events as $ev):?>
      <div class="event-item">
        <div class="event-date-box">
          <div class="month"><?php echo $ev[0];?></div>
          <div class="day"><?php echo $ev[1];?></div>
        </div>
        <div class="event-info">
          <h4><?php echo $ev[2];?></h4>
          <p><?php echo $ev[3];?></p>
        </div>
        <div class="event-time"><?php echo $ev[4];?></div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<?php require 'includes/footer.php';?>
