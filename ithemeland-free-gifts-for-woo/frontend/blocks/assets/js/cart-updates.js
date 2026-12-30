jQuery(function ($) {
    "use strict";

    let timer = null;
    let pending = false;
    let running = false;
    let revision = 0;

    // Observe item/quantity changes as well as totals: free gifts can leave the
    // total unchanged. Exclude our own renders to prevent a refresh loop.
    function cartFingerprint() {
        const cart = document.querySelector(".wp-block-woocommerce-cart, .wp-block-woocommerce-checkout");
        if (!cart) return "";
        const copy = cart.cloneNode(true);
        copy.querySelectorAll(".wp-block-wgb-wc-gift, .itg-shortoces-products").forEach(function (node) {
            node.remove();
        });
        const quantities = Array.from(cart.querySelectorAll("input.wc-block-components-quantity-selector__input")).map(function (input) {
            return input.value;
        });
        return copy.textContent.replace(/\s+/g, " ").trim() + JSON.stringify(quantities);
    }

    let lastFingerprint = cartFingerprint();

    function initializeDisplays() {
        if ($.fn.DataTable) {
            $(".it-gift-products-table").DataTable(window.WGBLDataTables.options({ ordering: false, bDestroy: true }));
        }
        $(document.body).trigger("it-enhanced-carousel");
    }

    async function refreshDisplays() {
        if (running || !pending) return;
        pending = false;
        running = true;
        const currentRevision = revision;
        const groups = Object.create(null);
        $(".itg-shortoces-products").each(function () {
            const type = $(this).attr("data-type") || "dropdown";
            const context = $(this).attr("data-wgbl-context") || wgb_vars.context || "cart";
            const key = context + ":" + type;
            if (!groups[key]) groups[key] = { type: type, context: context, displays: [] };
            groups[key].displays.push(this);
        });

        try {
            const renders = await Promise.all(Object.keys(groups).map(async function (key) {
                const group = groups[key];
                const response = await $.ajax({
                    url: wgb_vars.ajaxurl,
                    type: "POST",
                    dataType: "json",
                    data: { action: "update_block_cart_content", type: group.type, context: group.context, security: wgb_vars.nonce }
                });
                if (!response || !response.success || !response.data || typeof response.data.html !== "string") {
                    throw new Error("Invalid gift display response.");
                }
                if (response.data.disabled === true) return { key: key, disabled: true };
                const $content = $("<div>").append($.parseHTML(response.data.html, document, false));
                const $display = $content.find(".itg-shortoces-products").first();
                if (!$display.length) throw new Error("Missing gift display wrapper.");
                return { key: key, display: $display };
            }));
            // A newer cart change must never be overwritten by an older render.
            if (currentRevision === revision) {
                renders.forEach(function (render) {
                    groups[render.key].displays.forEach(function (display) {
                        if (document.documentElement.contains(display)) {
                            // Dispose replaced table instances before inserting the fresh display.
                            if ($.fn.DataTable) $(display).find(".it-gift-products-table").each(function () {
                                if ($.fn.DataTable.isDataTable(this)) $(this).DataTable().destroy();
                            });
                            if (render.disabled) $(display).remove();
                            else $(display).replaceWith(render.display.clone());
                        }
                    });
                });
                if (renders.length) initializeDisplays();
            }
        } catch (error) {
            // Leave the current UI intact on a transport failure; later cart
            // events retry. Eligibility remains enforced by the server.
            if (window.console) console.warn("Gift display refresh failed.", error);
        } finally {
            running = false;
            if (pending) refreshDisplays();
        }
    }

    function scheduleRefresh(immediate) {
        revision++;
        pending = true;
        clearTimeout(timer);
        timer = setTimeout(refreshDisplays, immediate ? 0 : 350);
    }

    const cart = document.querySelector(".wp-block-woocommerce-cart, .wp-block-woocommerce-checkout");
    if (cart) {
        new MutationObserver(function () {
            const fingerprint = cartFingerprint();
            if (fingerprint !== lastFingerprint) {
                lastFingerprint = fingerprint;
                scheduleRefresh(false);
            }
        }).observe(cart, { childList: true, subtree: true, characterData: true, attributes: true });
    }

    $(document.body).on("updated_cart_totals updated_checkout wc_fragments_refreshed wc-blocks_removed_from_cart wc-blocks_added_to_cart", function () {
        scheduleRefresh(false);
    });
    // Fired after a successful gift request and the Store API update settles.
    $(document.body).on("itfreegift_cart_gift_added", function () {
        lastFingerprint = cartFingerprint();
        scheduleRefresh(true);
    });
    $(document.body).on("change input", ".wp-block-woocommerce-cart .wc-block-components-quantity-selector__input", function () {
        const fingerprint = cartFingerprint();
        if (fingerprint !== lastFingerprint) {
            lastFingerprint = fingerprint;
            scheduleRefresh(false);
        }
    });
});
