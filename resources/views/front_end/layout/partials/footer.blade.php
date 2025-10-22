@php
    use App\Models\Page;
    
    $mainPages = Page::getByCategory('main');
    $footerPages = Page::getByCategory('footer');
    $policyPages = Page::getByCategory('policy');
    $helpPages = Page::getByCategory('help');
    
$siteName = getvalue('site_name', 'AI ESPORTS MASTERCUP');
    $siteDescription = getvalue('site_description', 'The ultimate esports tournament platform for players and teams of all skill levels.');
    $facebook = getvalue('social_facebook', '#');
    $twitter = getvalue('social_twitter', '#');
    $instagram = getvalue('social_instagram', '#');
    $discord = '#'; // Default value as this might not be in settings
@endphp

<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h4 class="highlight-line">{{ $siteName }}</h4>
                <p>{{ $siteDescription }}</p>
                <div class="d-flex mt-3">
                    @if($twitter)
                        <a href="{{ $twitter }}" class="social-icon" target="_blank"><i class="fab fa-x"></i></a>
                    @endif
                    @if($facebook)
                        <a href="{{ $facebook }}" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($instagram)
                        <a href="{{ $instagram }}" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                    <a href="{{ $discord }}" class="social-icon" target="_blank"><i class="fab fa-discord"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="highlight-line">Main Pages</h5>
                <ul class="list-unstyled">
                    <li><a href="/tournaments" class="footer-link">Tournaments</a></li>
                    <li><a href="/teams" class="footer-link">Teams</a></li>
                    <li><a href="/games" class="footer-link">Games</a></li>
                    <li><a href="/news" class="footer-link">News</a></li>
                    <li><a href="/contact" class="footer-link">Contact</a></li>
                    @foreach($mainPages as $page)
                        <li><a href="{{ route('page.show', $page->slug) }}" class="footer-link">{{ $page->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="highlight-line">Popular Games</h5>
                <ul class="list-unstyled">
                    @php
                        $games = App\Models\Game::inRandomOrder()->limit(5)->get();
                    @endphp
                    @foreach ($games as $game)
                    <li><a href="{{url('games/'.$game->game_name)}}" class="footer-link">{{$game->game_name}}</a></li>
                    
                    @endforeach
                    <li><a href="/games" class="footer-link">View All Games</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="highlight-line">Stay Updated</h5>
                <p>Subscribe to our newsletter for the latest tournaments and news.</p>
                <form class="mt-3" method="post" action="{{route('newsletter')}}">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control text-white" placeholder="Your email">
                        <button class="btn btn-primary " type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="mt-4 mb-4">
        <div class="row">
            <div class="col-md-6">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end d-flex">
                @foreach($policyPages as $page)
                    <a href="{{ route('page.show', $page->slug) }}" class="footer-link {{ !$loop->last ? 'me-3' : '' }}">{{ $page->title }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>