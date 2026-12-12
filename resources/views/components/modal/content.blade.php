@php
    $defaultHeaderClass = match ($color) {
        'primary'   => 'bg-primary text-white border-bottom',
        'danger'    => 'bg-danger text-white border-bottom',
        'success'   => 'bg-success text-white border-bottom',
        'info'      => 'bg-info text-white border-bottom',
        'dark'      => 'bg-dark text-white border-bottom',
        'secondary' => 'bg-secondary text-white border-bottom',
        'warning'   => 'bg-warning text-dark border-bottom',
        'light'     => 'bg-light text-dark border-bottom',
        'white'     => 'bg-white text-dark border-bottom',
        default     => $color ? "bg-{$color} text-white border-bottom" : 'border-bottom',
    };

    $modalTitle = (isset($titleSlot) && $titleSlot->isNotEmpty()) ? $titleSlot : $title;
    $hasCustomFooter = isset($footer) && $footer->isNotEmpty();
@endphp

@if($isForm)
    <x-form.form
        :action="$formAction"
        :method="$formMethod"
        :enctype="$formEnctype"
        :id="$id"
        class="modal-content {{ $contentClass }}"
    >
        @if($showHeader)
            @if(isset($header) && $header->isNotEmpty())
                <div class="modal-header {{ $headerClasses }}">
                    {{ $header }}
                </div>
            @else
                <div class="modal-header {{ $headerClasses }}">
                    <h5 @class(['modal-title fw-bold d-flex align-items-center', $titleColorClass, $titleClass]) @if($labelId) id="{{ $labelId }}" @endif>
                        @if($hasIcon)
                            <x-misc.icone :icon="$icon" :color="$resolvedIconColor" :class="$iconClass" />
                        @endif
                        {{ $modalTitle }}
                    </h5>

                    @if(isset($actions) && $actions->isNotEmpty())
                        <div class="d-flex align-items-center gap-2 ms-auto me-2">
                            {{ $actions }}
                        </div>
                    @endif

                    @if($dismissible)
                        <x-field.button
                            type="close"
                            :class="$closeButtonClass"
                            data-bs-dismiss="modal"
                            :aria-label="$closeLabel"
                        />
                    @endif
                </div>
            @endif
        @endif

        @if($rawBody)
            {{ $slot }}
        @else
            <div @class(['modal-body', $bodyClass])>
                {{ $slot }}
            </div>
        @endif

        @if($hasCustomFooter || $hasAutoButtons)
            <div class="modal-footer {{ $footerClass }}">
                @if($hasCustomFooter)
                    {{ $footer }}
                @else
                    @if(!empty($cancelLabel))
                        <x-field.button
                            type="button"
                            :color="$cancelColor"
                            :label="$cancelLabel"
                            :icon="$cancelIcon"
                            data-bs-dismiss="modal"
                        />
                    @endif

                    @if(!empty($submitLabel))
                        <x-field.button
                            type="submit"
                            :color="$submitColor"
                            :label="$submitLabel"
                            :icon="$submitIcon"
                        />
                    @endif
                @endif
            </div>
        @endif
    </x-form.form>
@else
    <div class="modal-content {{ $contentClass }}" @if($id) id="{{ $id }}" @endif {{ $attributes ?? '' }}>
        @if($showHeader)
            @if(isset($header) && $header->isNotEmpty())
                <div class="modal-header {{ $headerClasses }}">
                    {{ $header }}
                </div>
            @else
                <div class="modal-header {{ $headerClasses }}">
                    <h5 @class(['modal-title fw-bold d-flex align-items-center', $titleColorClass, $titleClass]) @if($labelId) id="{{ $labelId }}" @endif>
                        @if($hasIcon)
                            <x-misc.icone :icon="$icon" :color="$resolvedIconColor" :class="$iconClass" />
                        @endif
                        {{ $modalTitle }}
                    </h5>

                    @if(isset($actions) && $actions->isNotEmpty())
                        <div class="d-flex align-items-center gap-2 ms-auto me-2">
                            {{ $actions }}
                        </div>
                    @endif

                    @if($dismissible)
                        <x-field.button
                            type="close"
                            :class="$closeButtonClass"
                            data-bs-dismiss="modal"
                            :aria-label="$closeLabel"
                        />
                    @endif
                </div>
            @endif
        @endif

        @if($rawBody)
            {{ $slot }}
        @else
            <div @class(['modal-body', $bodyClass])>
                {{ $slot }}
            </div>
        @endif

        @if($hasCustomFooter || $hasAutoButtons)
            <div class="modal-footer {{ $footerClass }}">
                @if($hasCustomFooter)
                    {{ $footer }}
                @else
                    @if(!empty($cancelLabel))
                        <x-field.button
                            type="button"
                            :color="$cancelColor"
                            :label="$cancelLabel"
                            :icon="$cancelIcon"
                            data-bs-dismiss="modal"
                        />
                    @endif

                    @if(!empty($submitLabel))
                        <x-field.button
                            type="button"
                            :color="$submitColor"
                            :label="$submitLabel"
                            :icon="$submitIcon"
                        />
                    @endif
                @endif
            </div>
        @endif
    </div>
@endif
