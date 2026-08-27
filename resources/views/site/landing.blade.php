<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<meta name="mobile-web-app-capable" content="yes">

	<title>{{ config_cache('app.name', 'Pixelfed') }}</title>

	<link rel="canonical" href="{{ request()->url() }}" />

	<meta property="og:site_name" content="{{ config_cache('app.name', 'pixelfed') }}" />
	<meta property="og:title" content="{{ config_cache('app.name', 'pixelfed') }}" />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="{{request()->url()}}" />
	<meta property="og:image" content="{{ config_cache('app.banner_image') ?? url('storage/headers/default.jpg')}}" />
	<meta property="og:description" content="{{ config_cache('app.short_description') ?? 'Decentralized photo sharing social media powered by Pixelfed' }}" />
	<meta name="description" content="{{ config_cache('app.short_description') ?? 'Decentralized photo sharing social media powered by Pixelfed' }}" />
	<meta name="twitter:title" content="{{ config_cache('app.name', 'pixelfed') }}" />
    <meta name="twitter:description" content="{{ config_cache('app.short_description') ?? 'Decentralized photo sharing social media powered by Pixelfed' }}" />
    <meta name="twitter:image" content="{{ config_cache('app.banner_image') ?? url('storage/headers/default.jpg')}}" />
    <meta name="twitter:card" content="summary_large_image" />

	<meta name="medium" content="image">
	<meta name="theme-color" content="#10c5f8">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<link rel="manifest" href="{{url('/manifest.json')}}" />
	<link rel="icon" type="image/png" href="{{url('/img/favicon.png')}}">
	<link rel="apple-touch-icon" type="image/png" href="{{url('/img/favicon.png')}}">
	{{-- Inline the purged landing stylesheet (see purgecss.landing.config.js):
	     it is small after pruning, and inlining removes a render-blocking
	     round trip on first visit. --}}
	<style>{!! \Illuminate\Support\Facades\File::get(public_path('css/landing-static.css')) !!}</style>
	<link rel="preload" as="image" href="{{ url('/_landing/bg.webp')}}" />
</head>
	<body>
		<main id="content">
			<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
				<div class="container" style="max-width: 600px;">
					<a href="/" class="navbar-brand">
						<img src="{{ $landing['logo'] }}" width="40" height="40" alt="Logo">
						<span class="mr-3">{{ $landing['name'] }}</span>
					</a>
					<ul class="navbar-nav mr-auto"></ul>
					<div class="my-2 my-lg-0">
						<a class="btn btn-outline-light btn-sm rounded-pill font-weight-bold px-4" href="/login">Login</a>
						@if($landing['open_registration'] || $landing['curated_onboarding'])
						<a class="ml-2 btn btn-primary btn-primary-alt btn-sm rounded-pill font-weight-bold px-4" href="{{ $landing['open_registration'] ? '/register' : '/auth/sign_up' }}">Sign up</a>
						@endif
					</div>
				</div>
			</nav>

			<div class="landing-index-component">
				<section class="page-wrapper">
					<div class="container container-compact">
						<div class="card bg-bluegray-900" style="border-radius: 10px;">
							<div class="card-header bg-bluegray-800 nav-menu" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
								<ul class="nav justify-content-around">
									<li class="nav-item">
										<a href="/" class="nav-link active">About</a>
									</li>
									@if($landing['show_directory'])
									<li class="nav-item">
										<a href="/web/directory" class="nav-link">Directory</a>
									</li>
									@endif
									@if($landing['show_explore_feed'])
									<li class="nav-item">
										<a href="/web/explore" class="nav-link">Explore</a>
									</li>
									@endif
								</ul>
							</div>

							<div class="card-img-top p-2">
								<img
									src="{{ $landing['about']['banner_image'] }}"
									class="img-fluid rounded"
									style="width: 100%;max-height: 200px;object-fit: cover;"
									alt="Server banner image"
									height="200"
									onerror="this.src='/storage/headers/default.jpg';this.onerror=null;">
							</div>

							<div class="card-body">
								<div class="server-header">
									<p class="server-header-domain">{{ $landing['domain'] }}</p>
									<p class="server-header-attribution">
										Decentralized photo sharing social media powered by <a href="https://pixelfed.org" target="_blank">Pixelfed</a>
									</p>
								</div>

								<div class="server-stats">
									<div class="list-group">
										<div class="list-group-item bg-transparent">
											<p class="stat-value">{{ $formatCount($landing['stats']['posts_count']) }}</p>
											<p class="stat-label">Posts</p>
										</div>
										<div class="list-group-item bg-transparent">
											<p class="stat-value">{{ $formatCount($landing['stats']['active_users']) }}</p>
											<p class="stat-label">Active Users</p>
										</div>
										<div class="list-group-item bg-transparent">
											<p class="stat-value">{{ $formatCount($landing['stats']['total_users']) }}</p>
											<p class="stat-label">Total Users</p>
										</div>
									</div>
								</div>

								<div class="server-admin">
									<div class="list-group">
										@if(isset($landing['contact']['account']) && $landing['contact']['account'])
										<div class="list-group-item bg-transparent">
											<p class="item-label">Managed By</p>
											<a href="{{ $landing['contact']['account']['url'] }}" class="admin-card" target="_blank">
												<div class="d-flex">
													<img
														src="{{ $landing['contact']['account']['avatar'] }}"
														width="45"
														height="45"
														class="avatar"
														alt="{{ $landing['contact']['account']['username'] }}'s avatar"
														onerror="this.src='/storage/avatars/default.jpg';this.onerror=null;">
													<div class="user-info">
														<p class="display-name">{{ $landing['contact']['account']['display_name'] }}</p>
														<p class="username">&commat;{{ $landing['contact']['account']['username'] }}</p>
													</div>
												</div>
											</a>
										</div>
										@endif
										@if($landing['contact']['email'])
										<div class="list-group-item bg-transparent">
											<p class="item-label">Contact</p>
											<a href="mailto:{{ $landing['contact']['email'] }}?subject=Regarding {{ $landing['domain'] }}" class="admin-email" target="_blank">{{ $landing['contact']['email'] }}</a>
										</div>
										@endif
									</div>
								</div>

								<div class="accordion" id="accordion">
									<div class="card bg-bluegray-700">
										<div class="card-header bg-bluegray-800" id="headingOne">
											<h2 class="mb-0">
												<button class="btn btn-link btn-block" type="button" data-accordion-target="collapseOne">
													<span class="text-white h5">
														<i class="far fa-info-circle mr-2 text-muted"></i>
														About
													</span>
													<i class="far fa-chevron-down"></i>
												</button>
											</h2>
										</div>

										<div id="collapseOne" class="collapse">
											<div class="card-body about-text">
												<p>{!! $landing['about']['description'] !!}</p>
											</div>
										</div>
									</div>

									<div class="card bg-bluegray-700">
										<div class="card-header bg-bluegray-800" id="headingTwo">
											<h2 class="mb-0">
												<button class="btn btn-link btn-block text-left collapsed" type="button" data-accordion-target="collapseTwo">
													<span class="text-white h5">
														<i class="far fa-list mr-2 text-muted"></i>
														Server Rules
													</span>
													<i class="far fa-chevron-down"></i>
												</button>
											</h2>
										</div>
										<div id="collapseTwo" class="collapse">
											<div class="card-body">
												<div class="list-group list-group-rules">
													@foreach($landing['rules'] as $rule)
													<div class="list-group-item bg-bluegray-900">
														<div class="rule-id">{{ $rule['id'] }}</div>
														<div class="rule-text">{{ $rule['text'] }}</div>
													</div>
													@endforeach
												</div>
											</div>
										</div>
									</div>

									<div class="card bg-bluegray-700">
										<div class="card-header bg-bluegray-800" id="headingThree">
											<h2 class="mb-0">
												<button class="btn btn-link btn-block text-left collapsed" type="button" data-accordion-target="collapseThree">
													<span class="text-white h5">
														<i class="far fa-sparkles mr-2 text-muted"></i>
														Supported Features
													</span>
													<i class="far fa-chevron-down"></i>
												</button>
											</h2>
										</div>
										<div id="collapseThree" class="collapse">
											<div class="card-body card-features">
												<div class="card-features-cloud">
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Photo Posts</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Photo Albums</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Photo Filters</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Collections</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Comments</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Hashtags</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Likes</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Notifications</div>
													<div class="badge badge-success"><i class="far fa-check-circle"></i> Shares</div>
												</div>

												<div class="py-3">
													<p class="lead">
														<span>You can share up to <span class="font-weight-bold">{{ $landing['uploader']['album_limit'] }}</span> photos*</span>
														@if($landing['features']['video'])
														<span>or <span class="font-weight-bold">1</span> video*</span>
														@endif
														<span>at a time with a max caption length of <span class="font-weight-bold">{{ $landing['uploader']['max_caption_length'] }}</span> characters.</span>
													</p>
													<p class="small opacity-50">* - Maximum file size is {{ $formatBytes($landing['uploader']['max_photo_size']) }}</p>
												</div>

												<div class="list-group list-group-features">
													<div class="list-group-item bg-bluegray-900">
														<div class="feature-label">Federation</div>
														<i class="far fa-lg {{ $landing['features']['federation'] ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
													</div>

													<div class="list-group-item bg-bluegray-900">
														<div class="feature-label">Mobile App Support</div>
														<i class="far fa-lg {{ $landing['features']['mobile_apis'] ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
													</div>

													<div class="list-group-item bg-bluegray-900">
														<div class="feature-label">Stories</div>
														<i class="far fa-lg {{ $landing['features']['stories'] ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
													</div>

													<div class="list-group-item bg-bluegray-900">
														<div class="feature-label">Videos</div>
														<i class="far fa-lg {{ $landing['features']['video'] ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="footer-component">
						<div class="footer-component-links">
							<a href="/site/help">Help</a>
							<div class="spacer">·</div>
							<a href="/site/terms">Terms</a>
							<div class="spacer">·</div>
							<a href="/site/privacy">Privacy</a>
							<div class="spacer">·</div>
							@if($landing['show_legal_notice_link'])
							<a href="/site/legal-notice">Legal Notice</a>
							<div class="spacer">·</div>
							@endif
							<a href="https://pixelfed.org/mobile-apps" target="_blank">Mobile Apps</a>
						</div>

						<div class="footer-component-attribution">
							<div><span>© {{ date('Y') }} {{ $landing['domain'] }}</span></div>
							<div class="spacer">·</div>
							<div><a href="https://pixelfed.org" class="text-bluegray-500 font-weight-bold">Powered by Pixelfed</a></div>
							<div class="spacer">·</div>
							<div><span>v{{ $landing['version'] }}</span></div>
						</div>
					</div>
				</section>
			</div>
		</main>
		<script type="text/javascript">
			(function () {
				var nav = document.querySelector('nav.navbar');
				window.addEventListener('scroll', function () {
					nav.classList.toggle('bg-black', window.scrollY > 20);
				}, { passive: true });

				var buttons = document.querySelectorAll('[data-accordion-target]');
				buttons.forEach(function (btn) {
					btn.addEventListener('click', function () {
						var target = document.getElementById(btn.getAttribute('data-accordion-target'));
						var isOpen = target.classList.contains('show');
						document.querySelectorAll('.accordion .collapse.show').forEach(function (el) {
							el.classList.remove('show');
						});
						buttons.forEach(function (other) {
							var icon = other.querySelector('.far.fa-chevron-left, .far.fa-chevron-down');
							if (icon) {
								icon.className = 'far fa-chevron-down';
							}
						});
						if (!isOpen) {
							target.classList.add('show');
							var icon = btn.querySelector('.far.fa-chevron-down');
							if (icon) {
								icon.className = 'far fa-chevron-left text-primary';
							}
						}
					});
				});
			})();
		</script>
	</body>
</html>
