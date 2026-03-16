@extends('layouts/app-layout')
@section('content')
	<x-header></x-header>
	<div class="dash-board-main-wrapper">
		<x-sidebar></x-sidebar>
		<div class="main-center-content-m-left center-content search-sticky">
			<div class="question_answer__wrapper__chatbot">
				<div class="single__question__answer">
					<div class="question_user">
						<div class="left_user_info">
							<img src="assets/images/avatar/03.png" alt="avatar">
							<div class="question__user">what is intellectai?</div>
						</div>
						<div class="edit__icon openuptip" tooltip="Edit It">
							<i class="fa-regular fa-pen-to-square"></i>
						</div>
					</div>
					<div class="answer__area">
						<div class="thumbnail">
							<img src="assets/images/avatar/04.png" alt="avatar">
						</div>
						<div class="answer_main__wrapper">
							<h4 class="common__title">intellectai</h4>
							<p class="disc">
								The Open Unified Process, is a simplified version of the Rational Unified Process (RUP) used
								for agile and iterative software development. It was developed within the Eclipse Foundation
								and is based on the donation of process content by IBM. OpenUP targets small and colocated
								teams interested in agile and iterative development and is a lean Unified Process that
								applies iterative and incremental approaches within a structured lifecycle. It embraces a
								pragmatic approach and is positioned as an easy and flexible version of RUP [1][2][3]
							</p>
						</div>
					</div>
				</div>
			</div>
			<form action="#" class="search-form">
				<input type="text" placeholder="Message openup...">
				<button><i class="fa-regular fa-arrow-up"></i></button>
			</form>
		</div>
		<x-rightbar></x-rightbar>
	</div>
@endsection