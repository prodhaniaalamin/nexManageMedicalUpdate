<footer class="footer">
    <div class="footer-content">
        <div class="footer-top">
            <div class="footer-section">
            <a href="/" class="logo">
            @if(isset($settings) && $settings->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" style="height: 40px;">
            @else
                NexManage
            @endif
            </a>
                <!-- <h3>About Me</h3> -->
                 @if(isset($settings) && $settings->footer_about)
                <p>{{ $settings->footer_about }}</p>
                @endif
                <div class="footer-social">
                    @foreach($settings->social_media_links as $platform => $url)
                    <a href="{{ $url }}" target="_blank" title="{{ $platform }}">
                        <i class="fab fa-{{ strtolower($platform) }}"></i>
                    </a>
                    @endforeach
                </div>
            </div>
            


                <div class="footer-section">
                <h3>Contact Info</h3>
                <ul>
                    @if(isset($settings) && $settings->footer_email)
                    <li><i class="fas fa-envelope"></i> {{ $settings->footer_email }}</li>
                    @endif
                    @if(isset($settings) && $settings->footer_phone)
                    <li><i class="fas fa-phone"></i> {{ $settings->footer_phone }}</li>
                    @endif
                    @if(isset($settings) && $settings->footer_address)
                    <li><i class="fas fa-map-marker-alt"></i> {{ $settings->footer_address }}</li>
                    @endif
                </ul>
            </div>


            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/aboutme">About Me</a></li>
                    <li><a href="/portfolio">Portfolio</a></li>
                    <li><a href="/doctors">Doctors</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <!-- <h3>Terms & Policies</h3> -->
                <ul>
                    <li><a href="/terms">Terms of Service</a></li>
                    <li><a href="/privacy">Privacy Policy</a></li>
                    <li><a href="/cookie">Cookie Policy</a></li>
                    <li><a href="/legal">Legal Disclaimer</a></li>
                    </ul>
            </div>
            
        
        </div>
        
        <div class="footer-bottom">
             
            @if(isset($settings) && $settings->footer_copyright)
            <p>{{ $settings->footer_copyright }}</p>
             @endif
        </div>
    </div>
</footer>
