jQuery(function ($) {
    "use strict";

    var $enabled = $("#wgb-settings-floating-gift-widget");
    var $dependent = $(".wgb-floating-widget-dependent");
    var $stage = $(".wgb-floating-widget-preview-stage");
    var $button = $(".wgb-widget-preview-button");
    var $defaultIcon = $(".wgb-widget-preview-default-icon");
    var $libraryIcon = $(".wgb-widget-preview-library-icon");
    var $customIcon = $(".wgb-widget-preview-custom-icon");
    var $iconOptions = $(".wgb-widget-icon-options");
    var $panel = $(".wgb-panel-preview");
    var colorPalettes = {
        widget: {
            signature:{"floating_gift_widget_background_color":"#6842ff","floating_gift_widget_background_color_2":"#5129d6","floating_gift_widget_icon_color":"#ffffff","floating_gift_widget_badge_background_color":"#ff0080","floating_gift_widget_badge_text_color":"#ffffff","floating_gift_widget_hover_icon_color":"#ffffff","floating_gift_widget_shadow_color":"#5129d6","floating_gift_widget_gradient_angle":145},
            ocean:{floating_gift_widget_background_color:'#1697d5',floating_gift_widget_background_color_2:'#1555c0',floating_gift_widget_icon_color:'#ffffff',floating_gift_widget_badge_background_color:'#ffcc4d',floating_gift_widget_badge_text_color:'#27334a',floating_gift_widget_hover_icon_color:'#ffffff',floating_gift_widget_shadow_color:'#163a5f',floating_gift_widget_gradient_angle:145},
            emerald:{floating_gift_widget_background_color:'#24b47e',floating_gift_widget_background_color_2:'#0b7f58',floating_gift_widget_icon_color:'#ffffff',floating_gift_widget_badge_background_color:'#ff5a67',floating_gift_widget_badge_text_color:'#ffffff',floating_gift_widget_hover_icon_color:'#ffffff',floating_gift_widget_shadow_color:'#164c36',floating_gift_widget_gradient_angle:145},
            sunset:{floating_gift_widget_background_color:'#ff7a59',floating_gift_widget_background_color_2:'#e13f75',floating_gift_widget_icon_color:'#ffffff',floating_gift_widget_badge_background_color:'#ffd166',floating_gift_widget_badge_text_color:'#4a2630',floating_gift_widget_hover_icon_color:'#ffffff',floating_gift_widget_shadow_color:'#73372b',floating_gift_widget_gradient_angle:145},
            midnight:{floating_gift_widget_background_color:'#272738',floating_gift_widget_background_color_2:'#11111a',floating_gift_widget_icon_color:'#f5c95d',floating_gift_widget_badge_background_color:'#e8b84a',floating_gift_widget_badge_text_color:'#211a0d',floating_gift_widget_hover_icon_color:'#ffffff',floating_gift_widget_shadow_color:'#000000',floating_gift_widget_gradient_angle:145}
        },
        panel: {
            signature:{"floating_gift_panel_background_color":"#fbf9ff","floating_gift_panel_title_color":"#302044","floating_gift_panel_text_color":"#81738f","floating_gift_panel_accent_color":"#6842ff","floating_gift_panel_border_color":"#e2d9f5","floating_gift_panel_separator_color":"#eee7ff","floating_gift_panel_button_background_color":"#6842ff","floating_gift_panel_button_text_color":"#ffffff","floating_gift_panel_button_border_color":"#6842ff","floating_gift_panel_shadow_color":"#302044"},
            ocean:{floating_gift_panel_background_color:'#f7fbff',floating_gift_panel_title_color:'#102a43',floating_gift_panel_text_color:'#627d98',floating_gift_panel_accent_color:'#1687d9',floating_gift_panel_border_color:'#d4e6f2',floating_gift_panel_separator_color:'#e5f0f7',floating_gift_panel_button_background_color:'#1687d9',floating_gift_panel_button_text_color:'#ffffff',floating_gift_panel_button_border_color:'#1687d9',floating_gift_panel_shadow_color:'#163a5f'},
            emerald:{floating_gift_panel_background_color:'#f7fcf9',floating_gift_panel_title_color:'#12372a',floating_gift_panel_text_color:'#61776d',floating_gift_panel_accent_color:'#18a66a',floating_gift_panel_border_color:'#d4e9dd',floating_gift_panel_separator_color:'#e4f1e9',floating_gift_panel_button_background_color:'#18a66a',floating_gift_panel_button_text_color:'#ffffff',floating_gift_panel_button_border_color:'#18a66a',floating_gift_panel_shadow_color:'#164c36'},
            sunset:{floating_gift_panel_background_color:'#fff9f6',floating_gift_panel_title_color:'#3b1f1a',floating_gift_panel_text_color:'#8a6a62',floating_gift_panel_accent_color:'#f06449',floating_gift_panel_border_color:'#f1d9d1',floating_gift_panel_separator_color:'#f7e8e2',floating_gift_panel_button_background_color:'#f06449',floating_gift_panel_button_text_color:'#ffffff',floating_gift_panel_button_border_color:'#f06449',floating_gift_panel_shadow_color:'#73372b'},
            midnight:{floating_gift_panel_background_color:'#171724',floating_gift_panel_title_color:'#f7f4ff',floating_gift_panel_text_color:'#aaa5bd',floating_gift_panel_accent_color:'#e8b84a',floating_gift_panel_border_color:'#3b3b50',floating_gift_panel_separator_color:'#303044',floating_gift_panel_button_background_color:'#e8b84a',floating_gift_panel_button_text_color:'#211a0d',floating_gift_panel_button_border_color:'#e8b84a',floating_gift_panel_shadow_color:'#000000'}
        }
    };
    $('.wgb-floating-color-preset').each(function(){ $(this).data('palette-options', colorPalettes[$(this).data('palette-scope')] || {}); });
    $(document).trigger('wgb:palette-options-ready');


    function value(name, fallback) {
        var $field = $('[data-preview-name="settings[' + name + ']"]').filter(":not([type=hidden])").first();
        return $field.length && $field.val() !== "" ? $field.val() : fallback;
    }

    function hexToRgba(hex, opacity) {
        var clean = String(hex || "").replace("#", "");
        if (clean.length !== 6) return "rgba(84,24,232," + opacity + ")";
        return "rgba(" + parseInt(clean.slice(0, 2), 16) + "," + parseInt(clean.slice(2, 4), 16) + "," + parseInt(clean.slice(4, 6), 16) + "," + opacity + ")";
    }

    function selectedIcon() {
        return $iconOptions.find('input[data-preview-name="settings[floating_gift_widget_icon]"]:checked').val() || "default";
    }
    function syncColorPalette($select, apply) {
        var scope = $select.data('palette-scope'), preset = $select.val() || 'signature';
        $('.wgb-floating-color-fields--' + scope).prop('hidden', preset !== 'custom');
        if (!apply || preset === 'custom') return;
        $.each((colorPalettes[scope] || {})[preset] || {}, function (name, color) {
            $('[data-preview-name="settings[' + name + ']"]').val(color);
        });
        updatePreview();
    }

    function syncIconPreview() {
        var choice = selectedIcon();
        var base = String($iconOptions.data("icon-base") || "");
        $defaultIcon.toggleClass("is-hidden", choice !== "default");
        $libraryIcon.toggleClass("is-hidden", !/^([1-9]|1[0-2])$/.test(choice));
        $customIcon.toggleClass("is-hidden", choice !== "custom" || !$customIcon.attr("src"));
        if (/^([1-9]|1[0-2])$/.test(choice)) $libraryIcon.attr("src", base + choice + ".png");
        $iconOptions.find(".wgb-widget-icon-option").removeClass("is-selected");
        $iconOptions.find('input[data-preview-name="settings[floating_gift_widget_icon]"]:checked').closest(".wgb-widget-icon-option").addClass("is-selected");
    }

    function updatePreview() {
        $button.toggleClass('is-attention-animated', $('[data-preview-name="settings[floating_gift_widget_animation]"]:checkbox').is(':checked'));
        var size = parseFloat(value("floating_gift_widget_size", 60));
        var iconSize = parseFloat(value("floating_gift_widget_icon_size", 30));
        iconSize = Math.min(iconSize, Math.max(12, size - 6));
        var radius = parseFloat(value("floating_gift_widget_border_radius", 999));
        var shadowOpacity = parseFloat(value("floating_gift_widget_shadow_opacity", 34)) / 100;
        var bottomOffset = Math.min(parseFloat(value("floating_gift_widget_bottom_offset", 24)), 120);
        var sideOffset = Math.min(parseFloat(value("floating_gift_widget_side_offset", 24)), 120);
        var shadow = [
            value("floating_gift_widget_shadow_x", 0) + "px",
            value("floating_gift_widget_shadow_y", 12) + "px",
            value("floating_gift_widget_shadow_blur", 28) + "px",
            value("floating_gift_widget_shadow_spread", 0) + "px",
            hexToRgba(value("floating_gift_widget_shadow_color", "#5418e8"), shadowOpacity)
        ].join(" ");
        var panelShadowOpacity = parseFloat(value("floating_gift_panel_shadow_opacity", 20)) / 100;
        var panelShadow = [
            value("floating_gift_panel_shadow_x", 0) + "px",
            value("floating_gift_panel_shadow_y", 18) + "px",
            value("floating_gift_panel_shadow_blur", 55) + "px",
            value("floating_gift_panel_shadow_spread", 0) + "px",
            hexToRgba(value("floating_gift_panel_shadow_color", "#18141f"), panelShadowOpacity)
        ].join(" ");
        var gradient = "linear-gradient(" + value("floating_gift_widget_gradient_angle", 145) + "deg, " +
            value("floating_gift_widget_background_color", "#7c3cff") + ", " +
            value("floating_gift_widget_background_color_2", "#5418e8") + ")";

        $button.css({
            width: size + "px",
            height: size + "px",
            borderRadius: radius + "px",
            background: gradient,
            color: value("floating_gift_widget_icon_color", "#ffffff"),
            boxShadow: shadow,
            bottom: bottomOffset + "px",
            left: $("#wgb-widget-position").val() === "left" ? sideOffset + "px" : "auto",
            right: $("#wgb-widget-position").val() === "right" ? sideOffset + "px" : "auto"
        });
        $button.find("svg, img").css({ width: iconSize + "px", height: iconSize + "px" });
        $button.find("b").css({
            backgroundColor: value("floating_gift_widget_badge_background_color", "#ff0080"),
            color: value("floating_gift_widget_badge_text_color", "#ffffff")
        });
        $panel.css({
            width: parseFloat(value("floating_gift_panel_width", 370)) + "px",
            bottom: (size + bottomOffset + 14) + "px",
            left: $("#wgb-widget-position").val() === "left" ? sideOffset + "px" : "auto",
            right: $("#wgb-widget-position").val() === "right" ? sideOffset + "px" : "auto",
            backgroundColor: value("floating_gift_panel_background_color", "#ffffff"),
            borderColor: value("floating_gift_panel_border_color", "#e7e6e9"),
            borderWidth: value("floating_gift_panel_border_width", 1) + "px",
            borderRadius: value("floating_gift_panel_border_radius", 14) + "px",
            boxShadow: panelShadow
        });
        $panel.find(".wgb-panel-preview-header, .wgb-panel-preview-item").css("border-color", value("floating_gift_panel_separator_color", "#eeeaf2"));
        $panel.find(".wgb-panel-preview-header strong, .wgb-panel-preview-item strong").css("color", value("floating_gift_panel_title_color", "#17141f"));
        $panel.find(".wgb-panel-preview-header small, .wgb-panel-preview-header > span, .wgb-panel-preview-item small").css("color", value("floating_gift_panel_text_color", "#77717f"));
        $panel.find("ins").css("color", value("floating_gift_panel_accent_color", "#f52f73"));
        $panel.find("button").css({
            backgroundColor: value("floating_gift_panel_button_background_color", "#ffffff"),
            color: value("floating_gift_panel_button_text_color", "#f52f73"),
            borderColor: value("floating_gift_panel_button_border_color", "#ff4b87")
        });
        $stage.toggleClass("is-left", $("#wgb-widget-position").val() === "left").toggleClass("is-right", $("#wgb-widget-position").val() !== "left");
        syncIconPreview();

        $(".wgb-widget-color-field input[type=color]").each(function () {
            $(this).siblings("code").text($(this).val());
        });
    }

    function syncEnabled() {
        var enabled = $enabled.is(":checked");
        $(".wgb-floating-widget-settings-layout").prop("hidden", !enabled);
        $dependent.toggle(enabled);
    }

    $enabled.on("change", syncEnabled);
    $(document).on("input change", "#wgb-floating-widget-settings-form input, #wgb-floating-widget-settings-form select", updatePreview);
    $(document).on('change', '.wgb-floating-color-preset', function () { syncColorPalette($(this), true); });
    $iconOptions.on("change", 'input[data-preview-name="settings[floating_gift_widget_icon]"]', syncIconPreview);

    $button.on("mouseenter focus", function () {
        $button.css({
            color: value("floating_gift_widget_hover_icon_color", "#ffffff")
        });
    }).on("mouseleave blur", updatePreview);

    $("#wgb-floating-widget-upload-icon").on("click", function (event) {
        event.preventDefault();
        var $upload = $(this);
        var frame = wp.media({
            title: $upload.data("media-title") || "Select or Upload Widget Icon",
            button: { text: $upload.data("media-button") || "Use this icon" },
            library: { type: "image" },
            multiple: false
        });

        frame.on("select", function () {
            var attachment = frame.state().get("selection").first().toJSON();
            var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            $("#wgb-floating-widget-custom-icon-id").val(attachment.id);
            $(".wgb-widget-custom-icon-preview").attr("src", url).prop("hidden", false);
            $(".wgb-widget-upload-placeholder").prop("hidden", true);
            $("#wgb-floating-widget-remove-icon").removeClass("is-hidden");
            $iconOptions.find('input[data-preview-name="settings[floating_gift_widget_icon]"][value="custom"]').prop("checked", true);
            $customIcon.attr("src", url).removeClass("is-hidden");
            updatePreview();
        });
        frame.open();
    });

    $("#wgb-floating-widget-remove-icon").on("click", function (event) {
        event.preventDefault();
        event.stopPropagation();
        var $customChoice = $iconOptions.find('input[data-preview-name="settings[floating_gift_widget_icon]"][value="custom"]');
        var customWasSelected = $customChoice.is(":checked");
        $("#wgb-floating-widget-custom-icon-id").val(0);
        $(".wgb-widget-custom-icon-preview").attr("src", "").prop("hidden", true);
        $(".wgb-widget-upload-placeholder").prop("hidden", false);
        $(this).addClass("is-hidden");
        $customIcon.attr("src", "").addClass("is-hidden");
        if (customWasSelected) {
            $customChoice.prop("checked", false);
            $iconOptions.find('input[data-preview-name="settings[floating_gift_widget_icon]"][value="default"]').prop("checked", true);
        }
        updatePreview();
    });

    window.WGBAttention.attach($button[0], $stage[0], function () {
        return $button.hasClass('is-attention-animated');
    });

    syncEnabled();
    $('.wgb-floating-color-preset').each(function () { syncColorPalette($(this), false); });
    updatePreview();
});
