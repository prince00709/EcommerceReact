@extends('backend.layouts.app')

@section('content')

	<div class="aiz-titlebar text-left mt-2 mb-3">
		<div class="row align-items-center">
			<div class="col">
				<h1 class="h3">{{ translate('Selected Header') }}</h1>
			</div>
		</div>
	</div>

	@php
		$headerType = get_element_type_by_id(get_setting('header_element'));
		if ($headerType == 'header1') {
			$headerType = 'header1_other_page';
		}
	@endphp
	@include('header.' . $headerType)
	<br>

	<div class="row">
		<div class="col-md-8 mx-auto">
			<div class="card">
				<div class="card-header">
					<h6 class="mb-0">{{ translate('Header Setting') }}</h6>
				</div>

				<div class="card-body">
					<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
						@csrf
						<!-- Header Logo -->
						<div class="form-group row">
							<label class="col-md-3 col-from-label">{{ translate('Header Logo') }}</label>
							<div class="col-md-8">
								<div class=" input-group " data-toggle="aizuploader" data-type="image">
									<div class="input-group-prepend">
										<div class="input-group-text bg-soft-secondary font-weight-medium">
											{{ translate('Browse') }}
										</div>
									</div>
									<div class="form-control file-amount">{{ translate('Choose File') }}</div>
									<input type="hidden" name="types[]" value="header_logo">
									<input type="hidden" name="header_logo" class="selected-files"
										value="{{ get_setting('header_logo') }}">
								</div>
								<div class="file-preview"></div>
								<small
									class="text-muted">{{ translate("Minimum dimensions required: 244px width X 40px height.") }}</small>
							</div>
						</div>
						<!-- Show Language Switcher -->
						<div class="form-group row">
							<label class="col-md-3 col-from-label">{{translate('Show Language Switcher?')}}</label>
							<div class="col-md-8">
								<label class="aiz-switch aiz-switch-success mb-0">
									<input type="hidden" name="types[]" value="show_language_switcher">
									<input type="checkbox" name="show_language_switcher"
										@if(get_setting('show_language_switcher') == 'on') checked @endif>
									<span></span>
								</label>
							</div>
						</div>
						<!-- Show Currency Switcher -->
						<div class="form-group row">
							<label class="col-md-3 col-from-label">{{translate('Show Currency Switcher?')}}</label>
							<div class="col-md-8">
								<label class="aiz-switch aiz-switch-success mb-0">
									<input type="hidden" name="types[]" value="show_currency_switcher">
									<input type="checkbox" name="show_currency_switcher"
										@if(get_setting('show_currency_switcher') == 'on') checked @endif>
									<span></span>
								</label>
							</div>
						</div>
						<!-- Enable stikcy header -->
						<div class="form-group row">
							<label class="col-md-3 col-from-label">{{translate('Enable stikcy header?')}}</label>
							<div class="col-md-8">
								<label class="aiz-switch aiz-switch-success mb-0">
									<input type="hidden" name="types[]" value="header_stikcy">
									<input type="checkbox" name="header_stikcy" @if(get_setting('header_stikcy') == 'on')
									checked @endif>
									<span></span>
								</label>
							</div>
						</div>

						<div class="border-top pt-3">
							@foreach($element_type->element_styles as $style)

							<div class="form-group row">
								<label class="col-md-3 col-from-label">{{ translate($style->name) }}</label>
								<div class="col-md-8">
									<div class="input-group">
										<input type="hidden" name="types[]" value="{{ $style->name }}">
										<input type="text" class="form-control aiz-color-input" placeholder="#000000"
											name="{{ $style->name }}" value="{{ get_setting($style->name) }}">
										<div class="input-group-append">
											<span class="input-group-text p-0">
												<input data-target="{{ $style->name }}"
													class="aiz-color-picker border-0 size-40px" type="color"
													value="{{ get_setting($style->name) }}">
											</span>
										</div>
									</div>
								</div>
							</div>
							@endforeach
							<!-- Help line number -->
							<div class="form-group row">
								<label class="col-md-3 col-from-label">{{translate('Help line number')}}</label>
								<div class="col-md-8">
									<div class="form-group">
										<input type="hidden" name="types[]" value="helpline_number">
										<input type="text" class="form-control"
											placeholder="{{ translate('Help line number') }}" name="helpline_number"
											value="{{ get_setting('helpline_number') }}">
									</div>
								</div>
							</div>
							<div class="border-top pt-3">
								<!-- Header Nav Menus -->
								<label class="">{{translate('Header Nav Menu')}}</label>
								<div class="header-nav-menu">
									<input type="hidden" name="types[]" value="header_menu_labels">
									<input type="hidden" name="types[]" value="header_menu_links">
									@if (get_setting('header_menu_labels') != null)
										@foreach (json_decode(get_setting('header_menu_labels'), true) as $key => $value)
											<div class="row gutters-5">
												<div class="col-4">
													<div class="form-group">
														<input type="text" class="form-control" placeholder="{{translate('Label')}}"
															name="header_menu_labels[]" value="{{ $value }}">
													</div>
												</div>
												<div class="col">
													<div class="form-group">
														<input type="text" class="form-control"
															placeholder="{{ translate('Link with') }} http:// {{ translate('or') }} https://"
															name="header_menu_links[]"
															value="{{ json_decode(App\Models\BusinessSetting::where('type', 'header_menu_links')->first()->value, true)[$key] }}">
													</div>
												</div>
												<div class="col-auto">
													<button type="button"
														class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger"
														data-toggle="remove-parent" data-parent=".row">
														<i class="las la-times"></i>
													</button>
												</div>
											</div>
										@endforeach
									@endif
								</div>
								<button type="button" class="btn btn-soft-secondary btn-sm" data-toggle="add-more"
									data-content='<div class="row gutters-5">
																																														<div class="col-4">
																																															<div class="form-group">
																																																<input type="text" class="form-control" placeholder="{{translate('Label')}}" name="header_menu_labels[]">
																																															</div>
																																														</div>
																																														<div class="col">
																																															<div class="form-group">
																																																<input type="text" class="form-control" placeholder="{{ translate('Link with') }} http:// {{ translate('or') }} https://" name="header_menu_links[]">
																																															</div>
																																														</div>
																																														<div class="col-auto">
																																															<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">
																																															<i class="las la-times"></i>
																																														</button>
																																														 </div>
																																														</div>' data-target=".header-nav-menu">
									{{ translate('Add New') }}
								</button>
							</div>
							<br>
							<div class="border-top pt-3">
								<!-- Topbar Banner Large -->
								<div class="form-group row">
									<label class="col-md-3 col-from-label">{{ translate('Topbar Banner Large') }}</label>
									<div class="col-md-8">
										<div class=" input-group " data-toggle="aizuploader" data-type="image">
											<div class="input-group-prepend">
												<div class="input-group-text bg-soft-secondary font-weight-medium">
													{{ translate('Browse') }}
												</div>
											</div>
											<div class="form-control file-amount">{{ translate('Choose File') }}</div>
											<input type="hidden" name="types[]" value="topbar_banner">
											<input type="hidden" name="topbar_banner" class="selected-files"
												value="{{ get_setting('topbar_banner') }}">
										</div>
										<div class="file-preview"></div>
										<small
											class="text-muted">{{ translate('Will be shown in large device. Minimum dimensions required: 1920px width X 60px height.') }}</small>
									</div>
								</div>
								<!-- Topbar Banner Medium -->
								<div class="form-group row">
									<label class="col-md-3 col-from-label">{{ translate('Topbar Banner Medium') }}</label>
									<div class="col-md-8">
										<div class=" input-group " data-toggle="aizuploader" data-type="image">
											<div class="input-group-prepend">
												<div class="input-group-text bg-soft-secondary font-weight-medium">
													{{ translate('Browse') }}
												</div>
											</div>
											<div class="form-control file-amount">{{ translate('Choose File') }}</div>
											<input type="hidden" name="types[]" value="topbar_banner_medium">
											<input type="hidden" name="topbar_banner_medium" class="selected-files"
												value="{{ get_setting('topbar_banner_medium') }}">
										</div>
										<div class="file-preview"></div>
										<small
											class="text-muted">{{ translate('Will be shown in medium device. Minimum dimensions required: 810px width X 40px height.') }}</small>
									</div>
								</div>
								<!-- Topbar Banner Small -->
								<div class="form-group row">
									<label class="col-md-3 col-from-label">{{ translate('Topbar Banner Small') }}</label>
									<div class="col-md-8">
										<div class=" input-group " data-toggle="aizuploader" data-type="image">
											<div class="input-group-prepend">
												<div class="input-group-text bg-soft-secondary font-weight-medium">
													{{ translate('Browse') }}
												</div>
											</div>
											<div class="form-control file-amount">{{ translate('Choose File') }}</div>
											<input type="hidden" name="types[]" value="topbar_banner_small">
											<input type="hidden" name="topbar_banner_small" class="selected-files"
												value="{{ get_setting('topbar_banner_small') }}">
										</div>
										<div class="file-preview"></div>
										<small
											class="text-muted">{{ translate('Will be shown in small device. Minimum dimensions required: 428px width X 40px height.') }}</small>
									</div>
								</div>
								<!-- Topbar Banner Link -->
								<div class="form-group row">
									<label class="col-md-3 col-from-label">{{translate('Topbar Banner Link')}}</label>
									<div class="col-md-8">
										<div class="form-group">
											<input type="hidden" name="types[]" value="topbar_banner_link">
											<input type="text" class="form-control"
												placeholder="{{ translate('Link with') }} http:// {{ translate('or') }} https://"
												name="topbar_banner_link" value="{{ get_setting('topbar_banner_link') }}">
										</div>
									</div>
								</div>
							</div>

							<!-- Top Banner Management Section -->
							<div class="border-top pt-3 mt-4">
								<div class="form-group row">
									<label class="col-md-3 col-from-label">{{ translate('Show Top Banner?') }}</label>
									<div class="col-md-8">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="checkbox" id="top_banner_visibility" 
												@if(get_setting('top_banner_visibility') == '1') checked @endif>
											<span></span>
										</label>
									</div>
								</div>

								<label class="mb-3">{{ translate('Top Banner Content') }} ({{ translate('Maximum 3') }})</label>
								<div id="top-banners-list">
									@foreach($top_banners ?? [] as $banner)
										<div class="row gutters-5 mb-3 banner-item" data-id="{{ $banner->id }}">
											<div class="col-md-8">
												<div class="form-group">
													<input type="text" class="form-control banner-content" 
														placeholder="{{ translate('Banner Content') }}" 
														value="{{ $banner->content }}">
												</div>
											</div>
											<div class="col-md-2">
												<div class="form-group">
													<input type="number" class="form-control banner-sort-order" 
														placeholder="{{ translate('Order') }}" 
														value="{{ $banner->sort_order }}" min="0">
												</div>
											</div>
											<div class="col-md-1">
												<label class="aiz-switch aiz-switch-success mb-0">
													<input type="checkbox" class="banner-active" 
														@if($banner->is_active) checked @endif>
													<span></span>
												</label>
											</div>
											<div class="col-md-1">
												<button type="button" class="btn btn-icon btn-circle btn-sm btn-soft-danger delete-banner">
													<i class="las la-times"></i>
												</button>
											</div>
										</div>
									@endforeach
								</div>
								
								@if(count($top_banners ?? []) < 3)
									<button type="button" class="btn btn-soft-secondary btn-sm" id="add-banner-btn">
										<i class="las la-plus"></i> {{ translate('Add Banner') }}
									</button>
								@endif
								
								<button type="button" class="btn btn-success btn-sm ml-2" id="save-banners-btn">
									<i class="las la-save"></i> {{ translate('Save Banners') }}
								</button>
							</div>

							<!-- Header Navigation Categories Selection Section -->
							<div class="border-top pt-3 mt-4">
								<label class="mb-3">{{ translate('Select Categories for Navigation') }} ({{ translate('Maximum 2') }})</label>
								<div class="form-group">
									<div class="row">
										@foreach($parent_categories ?? [] as $category)
											<div class="col-md-6 mb-2">
												<label class="aiz-checkbox">
													<input type="checkbox" 
														name="header_categories[]" 
														value="{{ $category->id }}"
														class="header-category-checkbox"
														@if(in_array($category->id, $selected_categories ?? [])) checked @endif>
													<span class="aiz-square-check"></span>
													<span>{{ $category->getTranslation('name') }}</span>
												</label>
											</div>
										@endforeach
									</div>
									@if(count($parent_categories ?? []) == 0)
										<p class="text-muted">{{ translate('No parent categories found') }}</p>
									@endif
								</div>
								<button type="button" class="btn btn-success btn-sm" id="save-categories-btn">
									<i class="las la-save"></i> {{ translate('Save Categories') }}
								</button>
								<small class="d-block text-muted mt-2">
									{{ translate('Selected categories will appear in the main navigation menu. Child categories will be shown in the mega menu on hover.') }}
								</small>
							</div>

							<!-- Update Button -->
							<div class="mt-4 text-right">
								<button type="submit"
									class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Update') }}</button>
							</div>
					</form>
				</div>
			</div>
		</div>
	</div>

@endsection

{{-- modal --}}
@section('modal')
	<div class="image-show-overlay" id="image-show-overlay">
		<div class="d-flex justify-content-end my-3 mr-3">
			<button type="button" class="btn text-white d-flex align-items-center justify-content-center"><i
					class="las la-2x la-times"></i></button>
		</div>
		<div class="overlay-img">
			<img src="{{ static_asset('assets/img/authentication_pages/boxed.png') }}" class="w-100" alt="img-show">
		</div>
	</div>
@endsection

@section('script')
	{{-- Language,currency, stikcy header visibility --}}
	<script>
		$(document).ready(function () {
			function toggleVisibility(inputName, targetClass, toggleClass = null) {
				const isChecked = $(`input[name="${inputName}"]`).is(':checked');

				if (toggleClass) {
					if (isChecked) {
						$(`.${targetClass}`).addClass(toggleClass);
					} else {
						$(`.${targetClass}`).removeClass(toggleClass);
					}
				} else {
					if (isChecked) {
						$(`.${targetClass}`).removeClass('d-none');
					} else {
						$(`.${targetClass}`).addClass('d-none');
					}
				}
			}

			function updateUI() {
				toggleVisibility('show_language_switcher', 'lang-visibility');
				toggleVisibility('show_currency_switcher', 'currency-visibility');
				toggleVisibility('header_stikcy', 'stikcy-header-visibility', 'sticky-top');
			}

			updateUI();

			$('input[name="show_language_switcher"], input[name="show_currency_switcher"], input[name="header_stikcy"]').on('change', function () {
				updateUI();
			});
		});
	</script>

	{{-- top_header_bg_color --}}
	<script>
		$(document).ready(function () {
			function updateTopHeaderBgColor() {
				const newColor = $('input[name="top_header_bg_color"]').val();
				if (newColor) {
					$('.top-background-color-visibility').css('background-color', newColor);
				}
			}

			$('input[name="top_header_bg_color"]').on('input keyup change', function (e) {
				e.preventDefault();
				updateTopHeaderBgColor();
			});

			$('.aiz-color-picker').on('input change', function (e) {
				e.preventDefault();
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateTopHeaderBgColor();
		});
	</script>

	{{-- middle_header_bg_color --}}
	<script>
		$(document).ready(function () {
			function updateMiddleHeaderBgColor() {
				const newColor = $('input[name="middle_header_bg_color"]').val();
				if (newColor) {
					$('.middle-background-color-visibility').css('background-color', newColor);
				}
			}

			$('input[name="middle_header_bg_color"]').on('input keyup change', function (e) {
				e.preventDefault();
				updateMiddleHeaderBgColor();
			});

			$('.aiz-color-picker').on('input change', function (e) {
				e.preventDefault();
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateMiddleHeaderBgColor();
		});
	</script>

	{{-- bottom_header_bg_color --}}
	<script>
		$(document).ready(function () {
			function updateBottomHeaderBgColor() {
				const newColor = $('input[name="bottom_header_bg_color"]').val();
				if (newColor) {
					$('.bottom-background-color-visibility').css('background-color', newColor);
				}
			}

			$('input[name="bottom_header_bg_color"]').on('input keyup change', function (e) {
				e.preventDefault();
				updateBottomHeaderBgColor();
			});

			$('.aiz-color-picker').on('input change', function (e) {
				e.preventDefault();
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateBottomHeaderBgColor();
		});
	</script>

	{{-- top_header_text_color --}}
	<script>
		$(document).ready(function () {
			function updateTopHeaderTextColor(name, cssProp, selector) {
				const newColor = $('input[name="' + name + '"]').val();
				if (newColor) {
					$(selector).css(cssProp, newColor);
				}
			}
			$('input[name="top_header_text_color"]').on('input change', function () {
				updateTopHeaderTextColor('top_header_text_color', 'color', '.top-text-color-visibility');
			});

			$('.aiz-color-picker').on('input change', function () {
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateTopHeaderTextColor('top_header_text_color', 'color', '.top-text-color-visibility');
		});

	</script>

	{{-- middle_header_text_color --}}
	<script>
		$(document).ready(function () {
			function updateMiddleHeaderTextColor(name, cssProp, selector) {
				const newColor = $('input[name="' + name + '"]').val();
				if (newColor) {
					$(selector).css(cssProp, newColor);
				}
			}
			$('input[name="middle_header_text_color"]').on('input change', function () {
				updateMiddleHeaderTextColor('middle_header_text_color', 'color', '.middle-text-color-visibility');
			});

			$('.aiz-color-picker').on('input change', function () {
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateMiddleHeaderTextColor('middle_header_text_color', 'color', '.middle-text-color-visibility');
		});
	</script>

	{{-- bottom_header_text_color --}}
	<script>
		$(document).ready(function () {
			function updateBottomHeaderTextColor(name, cssProp, selector) {
				const newColor = $('input[name="' + name + '"]').val();
				if (newColor) {
					$(selector).css(cssProp, newColor);
				}
			}
			$('input[name="bottom_header_text_color"]').on('input change', function () {
				updateBottomHeaderTextColor('bottom_header_text_color', 'color', '.bottom-text-color-visibility');
			});

			$('.aiz-color-picker').on('input change', function () {
				const color = $(this).val();
				const target = $(this).data('target');
				$('input[name="' + target + '"]').val(color).trigger('change');
			});

			updateBottomHeaderTextColor('bottom_header_text_color', 'color', '.bottom-text-color-visibility');
		});
	</script>

	<script>
		$(document).ready(function () {
			let previousFileId = null;

			setInterval(function () {
				let fileId = $('.selected-files[name="header_logo"]').val();

				if (fileId && fileId !== previousFileId) {
					previousFileId = fileId;

					$.ajax({
						url: 'get-upload-file-name',
						method: 'POST',
						data: {
							_token: '{{ csrf_token() }}',
							id: fileId
						},
						success: function (res) {
							if (res.success) {
								// Full image path with domain + public
								let imagePath = '{{ url('public') }}/' + res.file_name;

								// Set to preview image
								$('#header-logo-preview').attr('src', imagePath);

								console.log("Live Image Path:", imagePath);
							}
							else {
								alert(res.message);
							}
						},
						error: function () {
							alert("Something went wrong.");
						}
					});
				}
			}, 500);
		});
	</script>

	{{-- Top Banner Management Script --}}
	<script>
		$(document).ready(function() {
			// Add new banner
			$('#add-banner-btn').on('click', function() {
				const bannerCount = $('.banner-item').length;
				if (bannerCount >= 3) {
					alert('{{ translate("Maximum 3 banners allowed") }}');
					return;
				}

				const newBannerHtml = `
					<div class="row gutters-5 mb-3 banner-item" data-id="new">
						<div class="col-md-8">
							<div class="form-group">
								<input type="text" class="form-control banner-content" 
									placeholder="{{ translate('Banner Content') }}">
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<input type="number" class="form-control banner-sort-order" 
									placeholder="{{ translate('Order') }}" value="0" min="0">
							</div>
						</div>
						<div class="col-md-1">
							<label class="aiz-switch aiz-switch-success mb-0">
								<input type="checkbox" class="banner-active" checked>
								<span></span>
							</label>
						</div>
						<div class="col-md-1">
							<button type="button" class="btn btn-icon btn-circle btn-sm btn-soft-danger delete-banner">
								<i class="las la-times"></i>
							</button>
						</div>
					</div>
				`;
				$('#top-banners-list').append(newBannerHtml);
				
				if ($('.banner-item').length >= 3) {
					$('#add-banner-btn').hide();
				}
			});

			// Delete banner
			$(document).on('click', '.delete-banner', function() {
				const bannerItem = $(this).closest('.banner-item');
				const bannerId = bannerItem.data('id');

				if (bannerId && bannerId !== 'new') {
					if (confirm('{{ translate("Are you sure you want to delete this banner?") }}')) {
						$.ajax({
							url: '{{ route("website.top-banner.delete", ":id") }}'.replace(':id', bannerId),
							method: 'POST',
							data: {
								_token: '{{ csrf_token() }}'
							},
							success: function(response) {
								if (response.success) {
									bannerItem.remove();
									if ($('.banner-item').length < 3) {
										$('#add-banner-btn').show();
									}
									AIZ.plugins.notify('success', response.message);
								}
							},
							error: function() {
								AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
							}
						});
					}
				} else {
					bannerItem.remove();
					if ($('.banner-item').length < 3) {
						$('#add-banner-btn').show();
					}
				}
			});

			// Save banners
			$('#save-banners-btn').on('click', function() {
				const banners = [];
				let emptyCount = 0;

				$('.banner-item').each(function() {
					const content = $(this).find('.banner-content').val();
					const bannerId = $(this).data('id');
					const contentTrimmed = content ? content.trim() : '';
					
					// Only process banners with content
					if (contentTrimmed !== '') {
						banners.push({
							id: bannerId,
							content: contentTrimmed,
							sort_order: $(this).find('.banner-sort-order').val() || 0,
							is_active: $(this).find('.banner-active').is(':checked') ? 1 : 0
						});
					} else {
						// Count empty banners for warning
						emptyCount++;
					}
				});

				// Check if there are any banners with content to save
				if (banners.length === 0) {
					AIZ.plugins.notify('danger', '{{ translate("Please add at least one banner with content") }}');
					return;
				}

				// Warn if there are empty banners (but still save the ones with content)
				if (emptyCount > 0) {
					AIZ.plugins.notify('warning', '{{ translate("Some empty banners were skipped. Only banners with content will be saved.") }}');
				}

				// Save each banner (only those with content)
				let savePromises = [];
				banners.forEach(function(banner) {
					if (banner.id === 'new') {
						// Create new banner
						savePromises.push(
							$.ajax({
								url: '{{ route("website.top-banner.store") }}',
								method: 'POST',
								data: {
									_token: '{{ csrf_token() }}',
									content: banner.content,
									sort_order: banner.sort_order,
									is_active: banner.is_active
								}
							})
						);
					} else {
						// Update existing banner
						savePromises.push(
							$.ajax({
								url: '{{ route("website.top-banner.update", ":id") }}'.replace(':id', banner.id),
								method: 'POST',
								data: {
									_token: '{{ csrf_token() }}',
									content: banner.content,
									sort_order: banner.sort_order,
									is_active: banner.is_active
								}
							})
						);
					}
				});

				$.when.apply($, savePromises).done(function() {
					AIZ.plugins.notify('success', '{{ translate("Banners saved successfully") }}');
					setTimeout(function() {
						location.reload();
					}, 1000);
				}).fail(function() {
					AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
				});
			});

			// Toggle banner visibility
			$('#top_banner_visibility').on('change', function() {
				const value = $(this).is(':checked') ? '1' : '0';
				$.ajax({
					url: '{{ route("website.top-banner.toggle-visibility") }}',
					method: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						value: value
					},
					success: function(response) {
						if (response.success) {
							AIZ.plugins.notify('success', response.message);
						}
					},
					error: function() {
						AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
					}
				});
			});

			// Category selection (max 2)
			$('.header-category-checkbox').on('change', function() {
				const checkedCount = $('.header-category-checkbox:checked').length;
				if (checkedCount > 2) {
					$(this).prop('checked', false);
					AIZ.plugins.notify('warning', '{{ translate("Maximum 2 categories can be selected") }}');
				}
			});

			// Save categories
			$('#save-categories-btn').on('click', function() {
				const selectedCategories = [];
				$('.header-category-checkbox:checked').each(function() {
					selectedCategories.push($(this).val());
				});

				if (selectedCategories.length === 0) {
					AIZ.plugins.notify('warning', '{{ translate("Please select at least one category") }}');
					return;
				}

				if (selectedCategories.length > 2) {
					AIZ.plugins.notify('danger', '{{ translate("Maximum 2 categories allowed") }}');
					return;
				}

				$.ajax({
					url: '{{ route("website.header-categories.save") }}',
					method: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						categories: selectedCategories
					},
					success: function(response) {
						if (response.success) {
							AIZ.plugins.notify('success', response.message);
							setTimeout(function() {
								location.reload();
							}, 1000);
						}
					},
					error: function(xhr) {
						if (xhr.responseJSON && xhr.responseJSON.message) {
							AIZ.plugins.notify('danger', xhr.responseJSON.message);
						} else {
							AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
						}
					}
				});
			});
		});
	</script>


@endsection