@extends('layouts.app')

@section('title', $title . ' - Max Cure Hospital')

@section('content')
<section class="page-title bg-1">
	<div class="overlay"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="block text-center">
					<span class="text-white">{{ $subtitle }}</span>
					<h1 class="text-capitalize mb-5 text-lg">{{ $title }}</h1>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				@foreach ($sections as $section)
					<div class="mb-5">
						<h3 class="mb-3 title-color">{{ $section['heading'] }}</h3>
						<p class="lead-text">{{ $section['body'] }}</p>
					</div>
				@endforeach
			</div>
		</div>
	</div>
</section>
@endsection
