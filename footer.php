<!-- Footer -->
<style>
.ltr-text {
    unicode-bidi: bidi-override;
    direction: ltr;
}
</style>
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><?php echo t('contact'); ?></h5>
                    <div class="contact-info">
                        <p><i class="fas fa-globe"></i> <?php echo $lang == 'ar' ? 'أكاديمية ميتشجان  للعلوم والتكنولوجيا ' : 'Michigan Academy of Science & Technology - Online Educational Academy'; ?></p>
                        
						<p>
  <i class="fas fa-phone"></i>
  <span dir="ltr" style="unicode-bidi: isolate;">
    +1 (248) 989-6002
  </span>
</p>
						
                        <p><i class="fas fa-envelope"></i> info@mast-edu.org</p>
                        <p><i class="fas fa-clock"></i> <?php echo $lang == 'ar' ? ' الأحد - الخميس: 8 ص - 5 م' : 'Sun - Thu: 8 AM - 5 PM '; ?> توقيت مكة المكرمة </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5><?php echo t('quick_links'); ?></h5>
					
					<ul class="navbar-nav ms-auto">
			    <li class="nav-item"><a class="nav-link" href="counseling.php"><?php echo t('counseling'); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="programs.php"><?php echo t('programs'); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="calendar.php"><?php echo t('calendar'); ?></a></li>			   
                <li class="nav-item"><a class="nav-link" href="alumni.php"><?php echo t('alumni'); ?></a></li>
				<li class="nav-item"><a class="nav-link active" href="faq.php"><?php echo t('faq'); ?></a></li>

            </ul>
					
					
					
	
                </div>
                
                <div class="col-lg-5 col-md-12 mb-4">
                    <h5><?php echo t('connect_with_us'); ?></h5>
                    <div class="social-links">
                        <a href="https://www.facebook.com/macademyps.net"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a target="_blank" href="https://www.youtube.com/@mast-edu"><i class="fab fa-youtube"></i></a>
                    </div>
                    <p class="mt-4"><?php echo $lang == 'ar' ? 'نوفر تعليماً عالي الجودة للطلاب في جميع أنحاء العالم. انضم إلينا لتحقيق أهدافك الأكاديمية والمهنية.' : 'We provide high-quality online education to students worldwide. Join us to achieve your academic and professional goals.'; ?></p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Michigan Academy of Science & Technology. <?php echo t('all_rights_reserved'); ?></p>
                <div class="footer-links">
                    <a href="privacy.php"><?php echo $lang == 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy'; ?></a>
                    <a href="terms_of_use_access.php"><?php echo $lang == 'ar' ? 'شروط الاستخدام و إتاحة الوصول' : 'Terms of Use'; ?></a>
                </div>
            </div>
        </div>
    </footer>
