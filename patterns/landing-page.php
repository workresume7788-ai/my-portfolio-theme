<?php
/**
 * Title: landing-page
 * Slug: portfolio-theme/landing-page
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header"} /-->

<style data-wp-block-html="css">
.back-to-top{
 position: relative;
}
.back-to-top div{
 position:absolute;
 left:50%;
 top:50vh;
 height:10px;
 width:10px;
 background-color:#666666;
 border-radius:50%; 
 transform:rotate(calc((360deg/10)*var(--v))) translate(0,40px);
 animation:loadingAnim 1s linear calc(0.1s*var(--v)) infinite;
 opacity:0;
 z-index:1;
}
@keyframes loadingAnim{
 from{opacity:1;}
 to{opacity:0;}
}
</style>

<script data-wp-block-html="js">
document.addEventListener("DOMContentLoaded",function(){
    var elem,i;
    for(i=0;i<=10;i++){
      elem=document.createElement("div");
      elem.style="--v:"+i;
      document.getElementById("back-to-top").append(elem);
    }     
    setTimeout(function(){
      document.getElementById("back-to-top").classList.toggle("back-to-top");
    },3000);      
});
</script>

<div id="back-to-top" class="back-to-top"></div>

<!-- wp:navigation {"textColor":"custom-color-2","overlay":"navigation-overlay","className":"navbar","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} /-->

<!-- wp:shortcode -->
[signin]
<!-- /wp:shortcode -->

<!-- wp:post-title {"level":1,"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"textAlign":"center","fontSize":"2.5rem"},"color":{"background":"#1a365d"},"spacing":{"padding":{"top":"15px","bottom":"15px","left":"15px","right":"15px"},"margin":{"top":"0","bottom":"var:preset|spacing|30"}},"border":{"color":"#0d1b2a","style":"solid","width":"3px"}},"textColor":"base"} /-->

<!-- wp:cover {"useFeaturedImage":true,"dimRatio":50,"isUserOverlayColor":true,"isDark":false,"textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-base-color has-text-color"><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading -->
<h2 class="wp-block-heading">Streamlining Workflows Through Data &amp; Automation</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>This past summer, I completed an intensive workshop focused on advanced Microsoft Excel automation and modern data integrity strategies. I now bring these cutting-edge, error-eliminating methods directly to your organization to streamline complex administrative workflows and ensure strict compliance.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:post-content /-->

<!-- wp:columns {"metadata":{"categories":["columns"],"patternName":"core/block/1094","name":"Landing Cards"}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"24px","left":"24px","right":"24px","top":"24px"}},"border":{"color":"#e2e8f0","width":"1px","radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color" style="border-color:#e2e8f0;border-width:1px;border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
<figure class="wp-block-image size-full" style="margin-bottom:20px"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/pic1.jpg" alt="Close-up of a computer screen displaying a clean data analytics dashboard with performance charts and graphs."  style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Advanced Excel &amp; Data Analytics</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I design automated spreadsheets, dynamic dashboards, and error-proof formulas that transform raw records into clear, actionable insights. Backed by advanced Microsoft Excel certifications, I eliminate manual entry bottlenecks while ensuring 100% calculation accuracy.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"left":"20px","right":"20px","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"width":"2px","radius":{"topLeft":"6px","topRight":"6px","bottomLeft":"6px","bottomRight":"6px"}},"color":{"background":"#1e293b"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" style="border-width:2px;border-top-left-radius:6px;border-top-right-radius:6px;border-bottom-left-radius:6px;border-bottom-right-radius:6px;background-color:#1e293b;padding-top:var(--wp--preset--spacing--20);padding-right:20px;padding-bottom:var(--wp--preset--spacing--20);padding-left:20px">View Excel Projects</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"24px","left":"24px","right":"24px","top":"24px"}},"border":{"color":"#e2e8f0","width":"1px","radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color" style="border-color:#e2e8f0;border-width:1px;border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
<figure class="wp-block-image size-full" style="margin-bottom:20px"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/pic2.jpg" alt="Overhead view of an organized wooden desk showing workflow diagrams and structured process planning notes."  style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Workflow &amp; Systems Optimization</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Bridging hands-on administrative support with modern information systems, I build structured workflows that keep daily operations running smoothly. I analyze existing office processes to remove repetitive tasks, standardize documentation, and boost team efficiency.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"left":"20px","right":"20px","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"width":"2px","radius":{"topLeft":"6px","topRight":"6px","bottomLeft":"6px","bottomRight":"6px"}},"color":{"background":"#1e293b"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" style="border-width:2px;border-top-left-radius:6px;border-top-right-radius:6px;border-bottom-left-radius:6px;border-bottom-right-radius:6px;background-color:#1e293b;padding-top:var(--wp--preset--spacing--20);padding-right:20px;padding-bottom:var(--wp--preset--spacing--20);padding-left:20px">Explore Workflows</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"24px","left":"24px","right":"24px","top":"24px"}},"border":{"color":"#e2e8f0","width":"1px","radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color" style="border-color:#e2e8f0;border-width:1px;border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
<figure class="wp-block-image size-full" style="margin-bottom:20px"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/pic3.jpg" alt="Close-up of a metallic padlock resting on a laptop keyboard, symbolizing data security and regulatory compliance."  style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Data Integrity &amp; Compliance</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I safeguard high-stakes, confidential records through strict validation protocols and meticulous organizational oversight. Operating in fast-paced environments where precision is non-negotiable, I ensure every database and filing system meets rigorous regulatory standards.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"left":"20px","right":"20px","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"width":"2px","radius":{"topLeft":"6px","topRight":"6px","bottomLeft":"6px","bottomRight":"6px"}},"color":{"background":"#1e293b"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" style="border-width:2px;border-top-left-radius:6px;border-top-right-radius:6px;border-bottom-left-radius:6px;border-bottom-right-radius:6px;background-color:#1e293b;padding-top:var(--wp--preset--spacing--20);padding-right:20px;padding-bottom:var(--wp--preset--spacing--20);padding-left:20px">Review Standards</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:block {"ref":1103} /-->

<!-- wp:template-part {"slug":"footer"} /-->

<style data-wp-block-html="css">
.back-to-top-btn{  
  position: fixed;
  bottom: 20px;
  left: 90%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background-color: #f0bf4c;
  color: #6a00b0;
  padding: 10px;  
  width: 20px;
  height: 20px;
  border-radius: 5px;  
  text-decoration: none;
  transition: color 0.3s ease;
  scroll-behavior: smooth;
}
.back-to-top-btn:hover, .back-to-top-btn:focus{
  color: #1b0717;
}
</style>

<a href="#back-to-top" class="back-to-top-btn" title="back-to-top"><i class="fa-solid fa-arrow-up"></i></a>