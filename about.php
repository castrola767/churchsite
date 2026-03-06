<?php
$pageTitle = 'About Us – Community Fellowship Church Kanyariri';
$activeNav = 'about';
require 'includes/header.php';

$coreValues = [
  ['📖','Relationship with God','Faithful engagement in Holy Scriptures as the foundation of our walk with God.'],
  ['🙏','Prayer','Prayer is our lifeline — we pray without ceasing, believing God hears and answers.'],
  ['🕊️','Humility','We approach God and one another with meekness and a teachable heart.'],
  ['🫂','Communion','Fellowship, worship, and listening to God in a spirit of unity and openness.'],
  ['🤝','Community','Care, compassion, and empowerment for every member and those around us.'],
  ['💎','Stewardship &amp; Excellence','Acting with integrity and excellence in every area entrusted to us by God.'],
  ['🧑‍🤝‍🧑','Servant Leadership','Leading by example, following Christ who came not to be served but to serve.'],
];
?>

<style>
  .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start;}
  .values-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;margin-top:2.5rem;}
  .value-card{background:white;border-radius:16px;padding:1.4rem;border-left:4px solid var(--blue);box-shadow:0 3px 14px rgba(0,0,0,.06);}
  .value-card .vi{font-size:1.5rem;margin-bottom:.55rem;}
  .value-card h4{font-weight:700;margin-bottom:.35rem;font-size:.95rem;color:var(--navy);}
  .value-card p{font-size:.86rem;color:var(--muted);line-height:1.6;}
  .vm-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:2.5rem;}
  .vm-card{border-radius:20px;padding:2.2rem;color:white;}
  .vm-card h3{font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:.8rem;color:var(--light);}
  .vm-card p{color:rgba(255,255,255,.78);line-height:1.85;font-size:.95rem;}
  @media(max-width:900px){.about-grid,.vm-grid{grid-template-columns:1fr;}.values-grid{grid-template-columns:1fr;}}
</style>

<div class="page-hero">
  <div class="page-hero-content">
    <div class="page-badge">✦ Our Story ✦</div>
    <h1>About <em>CFC</em><br>Kanyariri</h1>
    <p>We are a community rooted in the Book of Acts, proclaiming the Full Gospel and extending the love of Christ to all.</p>
  </div>
</div>

<!-- WHO WE ARE -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner about-grid">
    <div>
      <span class="section-label">Who We Are</span>
      <h2 class="section-title">A Community <em>Rooted</em> in Acts</h2>
      <p style="color:var(--muted);line-height:1.9;margin-bottom:1.2rem;">We are a community that believes in the community in the Book of Acts. We seek to extend the love of Christ to all.</p>
      <p style="color:var(--muted);line-height:1.9;margin-bottom:1.2rem;">We believe in the Full Gospel of Jesus Christ and the purpose of the church is to proclaim it — to our neighbours in Kanyariri, to nearby areas, and to the nations.</p>
      <p style="color:var(--muted);line-height:1.9;">We are located in Muthure along the Western By-Pass, opposite Muthure Foot Bridge. You are welcome to join us any Sunday!</p>
      <div class="scripture-banner" style="margin-top:2rem;padding:1.8rem;">
        <blockquote style="font-size:1.05rem;">"Just say a word and my servant will be healed."</blockquote>
        <cite>— Matthew 8:8b &nbsp;|&nbsp; Our Church Motto</cite>
      </div>
    </div>
    <div>
      <div style="background:linear-gradient(135deg,var(--navy),#3a1060);border-radius:22px;padding:2.8rem 2.2rem;color:white;text-align:center;">
        <div style="font-size:4rem;margin-bottom:1.2rem;">✝</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.7rem;margin-bottom:.8rem;">Community Fellowship Church</h3>
        <p style="opacity:.78;font-size:.95rem;line-height:1.75;">Kanyariri, Kenya</p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.9rem;margin-top:1.5rem;">
          <?php
          $stats = [['Acts','Our Model'],['Full Gospel','Our Message'],['The Nations','Our Vision'],['All People','Our Welcome']];
          foreach($stats as $s):?>
          <div style="background:rgba(255,255,255,.12);border-radius:12px;padding:.9rem;">
            <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--light);"><?php echo $s[0];?></div>
            <div style="font-size:.72rem;opacity:.7;margin-top:.2rem;"><?php echo $s[1];?></div>
          </div>
          <?php endforeach;?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VISION & MISSION -->
<section style="background:white;padding:5rem 5%;">
  <div class="inner">
    <span class="section-label">Our Direction</span>
    <h2 class="section-title">Vision &amp; <em>Mission</em></h2>
    <div class="vm-grid">
      <div class="vm-card" style="background:linear-gradient(135deg,var(--navy),#0d2d5c);">
        <div style="font-size:2rem;margin-bottom:.8rem;">👁️</div>
        <h3>Our Vision</h3>
        <p>To become a community of believers that's transformed by the Word of God through the power of the Holy Spirit and growing in the grace and knowledge of Jesus Christ.</p>
      </div>
      <div class="vm-card" style="background:linear-gradient(135deg,#3a1060,var(--navy));">
        <div style="font-size:2rem;margin-bottom:.8rem;">🎯</div>
        <h3>Our Mission</h3>
        <p>To proclaim the Full Gospel of Jesus Christ, prepare, equip, and send quality disciples to neighboring areas and the nations — that all may be saved and become His disciples too.</p>
      </div>
    </div>
  </div>
</section>

<!-- CORE VALUES -->
<section style="background:var(--offwhite);padding:5rem 5%;">
  <div class="inner">
    <span class="section-label">What Guides Us</span>
    <h2 class="section-title">Our <em>Core Values</em></h2>
    <div class="values-grid">
      <?php foreach($coreValues as $i => $v):?>
      <div class="value-card">
        <div class="vi"><?php echo $v[0];?></div>
        <h4><?php echo ($i+1).'. '.html_entity_decode($v[1]);?></h4>
        <p><?php echo $v[2];?></p>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,var(--navy) 0%,#0d2d5c 50%,#3a1060 100%);padding:5rem 5%;text-align:center;">
  <div class="inner">
    <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.8rem);color:white;margin-bottom:1rem;">Come &amp; Be Part of the <em style="color:var(--light);">Community</em></h2>
    <p style="color:rgba(255,255,255,.72);max-width:500px;margin:0 auto 2rem;line-height:1.85;">We welcome everyone — wherever you are on your journey with God. Come as you are.</p>
    <a href="contact.php" class="btn-primary">Visit Us This Sunday</a>
    <a href="salvation.php" class="btn-white">Know Salvation</a>
  </div>
</section>

<?php require 'includes/footer.php';?>
