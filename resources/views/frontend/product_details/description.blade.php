<div class="pdp-desc-card mb-4">
    <div class="pdp-desc-tabs">
        <a href="#tab_default_1" data-toggle="tab" class="pdp-desc-tab active show">{{ translate('Description') }}</a>
        @if ($detailedProduct->video_link != null)
            <a href="#tab_default_2" data-toggle="tab" class="pdp-desc-tab">{{ translate('Video') }}</a>
        @endif
        @if ($detailedProduct->pdf != null)
            <a href="#tab_default_3" data-toggle="tab" class="pdp-desc-tab">{{ translate('Downloads') }}</a>
        @endif
    </div>

    <div class="tab-content pdp-desc-content">
        <div class="tab-pane fade active show" id="tab_default_1">
            <div class="mw-100 text-left aiz-editor-data">
                <?php echo $detailedProduct->getTranslation('description'); ?>
            </div>
        </div>

        <div class="tab-pane fade" id="tab_default_3">
            <div class="text-center py-4">
                <a href="{{ uploaded_asset($detailedProduct->pdf) }}" class="pdp-download-btn">
                    <i class="las la-download"></i> {{ translate('Download') }}
                </a>
            </div>
        </div>
    </div>
</div>
