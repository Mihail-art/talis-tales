var g5plus_widget_acf = g5plus_widget_acf || {};
(function ($) {
    "use strict";
    g5plus_widget_acf = {
        init: function () {
            var _self = this;
            $(document).on('click','.widget_acf_accordion h3.title',function () {
                var $parent = $(this).parent();
                var $fieldset = $('.fieldset', $parent);
                var $collapse = $fieldset.attr('data-collapse');
                if ((typeof $collapse) == 'undefined' || $collapse == '1') {
                    $fieldset.slideDown();
                    $fieldset.attr('data-collapse', '0');
                    $('span', $(this)).removeClass('collapse-in');
                    $('span', $(this)).addClass('collapse-out');
                } else {
                    $fieldset.slideUp();
                    $fieldset.attr('data-collapse', '1');
                    $('span', $(this)).removeClass('collapse-out');
                    $('span', $(this)).addClass('collapse-in');
                }
            });



            $(document).on('keyup','.widget_acf_accordion input[data-title="1"]',function () {
                var $title = $(this).val();
                var $parent = $(this).attr('data-section-id');
                if ($title == '') {
                    $title = 'New Section';
                }
                $('span:last-child', '#' + $parent + ' h3.title').text($title);
            });


            $(document).on('click','.widget_acf_wrap .button.add',function () {
                _self.addSection($(this));
            });

            $(document).on('click','.widget_acf_wrap .button.deletion',function () {
                _self.delSection($(this));
            });

            _self.uploadImage();
            _self.removeImage();


            $(document).on('widget-added widget-updated', function (event,$widget) {
                var $wrap = $widget.find('.widget_acf_wrap');
                if ($wrap.length) {
                    _self.initCheckbox($wrap);
                    _self.initSelect2($wrap);
                    _self.registerRequireElement($wrap);

                    if ($.isFunction($.fn.sortable)){
                        $('.accordion-wrap',$wrap).sortable({
                            update: function(){
                                _self.reIndexSection($wrap);
                            }
                        });
                    }
                }
            });
        },
        addSection: function ($elm) {
            var _self = this;
            var $data_section_wrap = $elm.closest('.widget_acf_wrap');
            var $section = $('.widget_acf_accordion', $data_section_wrap).last().clone(true);
            $('input', $($section)).each(function () {
                $(this).val('');
            });
            $('.media img', $section).remove();
            $('.media .remove-media', $section).remove();

            $('h3.title span', $section).last().html('New Section');
            $('.fieldset', $section).attr('data-collapse', 0);
            $('.fieldset', $section).show();
            $('input', $section).first().focus();
            $('.widget_acf_accordion', $data_section_wrap).last().after($section);

            _self.reIndexSection($data_section_wrap);

            var $wrap = $('.widget_acf_accordion', $data_section_wrap).last();
            $('div.select-wrap', $wrap).each(function () {
                var $label = $('label', $(this)).clone(false);
                var $select = $('select', $(this)).clone(false);
                var $input = $('input[type="hidden"]', $(this)).clone(false);
                $select.removeClass('select2-offscreen');
                $(this).empty();
                if (typeof $label != 'undefined') {
                    $(this).append($label);
                }
                if (typeof $input != 'undefined') {
                    $(this).append($input);
                }
                if (typeof $select != 'undefined') {
                    $(this).append($select);
                }

            });
            _self.initSelect2($wrap);
            _self.initCheckbox($wrap);
            _self.registerRequireElement($wrap);
        },
        delSection: function ($elm) {
            var _self = this;
            var $wrap = $elm.closest('.widget_acf_wrap');
            var $items = $('.widget_acf_accordion', $($wrap)).length;
            if ($items > 1) {
                $($elm).closest('.widget_acf_accordion').remove();
                _self.reIndexSection($wrap);
            } else {
                $('input', $($wrap)).each(function () {
                    $(this).val('');
                });
                $('h3.title span', $($wrap)).last().html('New Section');
            }
            $($wrap).find('input').trigger('change');
        },
        reIndexSection : function ($wrap) {
            var $section = '.widget_acf_accordion';
            var $prefix_id = 'widget_acf_accordion_';
            $($section, $wrap).each(function ($index) {
                $(this).attr('id', $prefix_id + $index);
                $('input', $(this)).each(function () {
                    if (typeof $(this).attr('name') != 'undefined') {
                        $(this).attr(
                            "name", $(this).attr("name").replace(/\[(\d+)\](?!.*\[\d+\])/, '[' + $index + ']')
                        );
                    }
                    $(this).attr(
                        "id", $(this).attr("id").replace(/[0-9]$/, $index)
                    );
                    $(this).attr(
                        "data-section-id", ($prefix_id + $index)
                    );
                    $(this).trigger('change');
                });

                $('div[data-require-element-id]', $(this)).each(function () {
                    $(this).attr(
                        "data-require-element-id", $(this).attr("data-require-element-id").replace(/[0-9]$/, $index)
                    );
                });


                $('select', $(this)).each(function () {
                    if (typeof $(this).attr('name') != 'undefined') {
                        $(this).attr(
                            "name", $(this).attr("name").replace(/\[(\d+)\](?!.*\[\d+\])/, '[' + $index + ']')
                        );
                    }
                    $(this).attr(
                        "id", $(this).attr("id").replace(/[0-9]$/, $index)
                    );
                });
                $('a.button.deletion').each(function () {
                    $(this).attr(
                        "data-section-id", ($prefix_id + $index)
                    );
                });
            });
        },
        initSelect2: function ($wrap) {
            if ($.isFunction($.fn.select2)) {
                var _self = this;
                $('select.select2', $wrap).each(function () {
                    var id = $(this).attr('id');
                    var divSelect2 = $(this).next();
                    if (typeof (divSelect2) != 'undefined') {
                        divSelect2.remove();
                    }
                    $(this).select2({width : '100%'});
                    var $multiple = $(this).attr('data-multiple');
                    if (typeof($multiple) != 'undefined' && $multiple == '1') {
                        var $input = $('input', $(this).parent()).first();
                        var $values = $($input).val().split(',');
                        for (var i = 0; i < $values.length; i++) {
                            var $element = $(this).find('option[value="'+ $values[i] +'"]');
                            $element.detach();
                            $(this).append($element);
                        }
                        $(this).val($values).trigger('change');
                        $(this).on('select2:selecting',function(e){
                            var ids = $(this).val();
                            if (typeof (ids) == 'undefined' || ids == null)
                                ids = '';
                            if (ids != "") {
                                ids += ",";
                            }
                            ids += e.params.args.data.id;
                            $($input).val(ids);
                        }).on('select2:unselecting',function(e){
                            var ids = $($input).val();
                            var arr_ids = ids.split(",");
                            var newIds = "";
                            for (var i = 0; i < arr_ids.length; i++) {
                                if (arr_ids[i] != e.params.args.data.id) {
                                    if (newIds != "") {
                                        newIds += ",";
                                    }
                                    newIds += arr_ids[i];
                                }
                            }
                            $($input).val(newIds);
                        }).on('select2:select',function(e){
                            var element = e.params.data.element;
                            var $element = $(element);
                            $element.detach();
                            $(this).append($element);
                            $(this).trigger("change");
                        });

                    }
                    var data_select_icon = $(this).attr('data-select-icon');
                    if (typeof data_select_icon != 'undefined' && data_select_icon == '1') {
                        $(this).select2({
                            formatResult: _self.formatIconState,
                            formatSelection: _self.formatIconState
                        });
                    }
                });
            }
        },
        initCheckbox:  function ($wrap) {
            $('.checkbox', $wrap).each(function () {
                var $checkbox = $(this);
                $checkbox.off();
                $checkbox.change(function () {
                    if ($checkbox.is(':checked')) {
                        $checkbox.val('1');
                    } else {
                        $checkbox.val('0');
                    }
                })
            });
        },
        registerRequireElement: function ($wrap) {
            var _self = this;
            $('input, select', $wrap).change(function () {
                _self.initRequireElement($(this));
            })
        },
        formatIconState: function (state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span><i class="' + state.element[0].value.toLowerCase() + '"/> ' + state.text + '</span>'
            );
            return $state;
        },
        initRequireElement: function ($wrap) {
            var id = $wrap.attr('id');
            var value = $wrap.val();

            $('div[data-require-element-id="' + id + '"]').each(function () {
                var compare = $(this).attr('data-require-compare');
                var values = $(this).attr('data-require-values');
                if (typeof values != 'undefined' && values != '') {
                    values = values.split(',');
                }
                var isShow = false;
                if (compare == '!=')
                    isShow = true;

                $.each(values, function ($i, $v) {
                    if ($v == value) {
                        isShow = compare == '=';
                        return;
                    }
                });
                if (isShow) {
                    $(this).show();
                } else {
                    $(this).hide();
                }

            });
        },
        uploadImage: function () {
            $(document).on('click','.widget-acf-upload-button',function (event) {
                event.preventDefault();
                if (wp.media.frames.gk_frame) {
                    wp.media.frames.gk_frame.open();
                    wp.media.frames.gk_frame.clicked_button = $(this);
                    return;
                }

                // configuration of the media manager new instance
                wp.media.frames.gk_frame = wp.media({
                    title: 'Select image',
                    multiple: false,
                    library: {
                        type: 'image'
                    },
                    button: {
                        text: 'Use selected image'
                    }
                });

                wp.media.frames.gk_frame.clicked_button = $(this);

                // Function used for the image selection and media manager closing
                var gk_media_set_image = function () {
                    var selection = wp.media.frames.gk_frame.state().get('selection');

                    // no selection
                    if (!selection) {
                        return;
                    }

                    // iterate through selected elements
                    selection.each(function (attachment) {
                        var url = attachment.attributes.url;
                        var parent = $(wp.media.frames.gk_frame.clicked_button).parent();
                        var img = $('img', parent);
                        var buttonRemove = $('a.remove-media', parent);

                        var inputId = $('input[data-type="id"]', parent);
                        var inputUrl = $('input[data-type="url"]', parent);
                        var width = wp.media.frames.gk_frame.clicked_button.attr('data-width');
                        var height = wp.media.frames.gk_frame.clicked_button.attr('data-height');
                        if (typeof width == 'undefined') {
                            width = 46;
                        }
                        if (typeof height == 'undefined') {
                            height = 28;
                        }
                        if (img.length <= 0) {
                            img = '<img src="" width="' + width + '" height="' + height + '">';
                            img = $(img);
                        }
                        img.attr('src', url);
                        inputUrl.val(url);
                        inputId.val(attachment.attributes.id);
                        inputUrl.trigger('change');
                        inputId.trigger('change');
                        parent.prepend(img);

                        if (buttonRemove.length <= 0) {
                            buttonRemove = $('<a href="javascript:void(0);" class="button remove-media">Remove</a>');
                            buttonRemove.insertAfter(wp.media.frames.gk_frame.clicked_button);
                        }
                    });
                };
                // closing event for media manger
                //wp.media.frames.gk_frame.on('close', gk_media_set_image);
                // image selection event
                wp.media.frames.gk_frame.on('select', gk_media_set_image);
                // showing media manager
                wp.media.frames.gk_frame.open();

            });
        },
        removeImage: function () {
            $(document).on('click','.widget_acf_wrap .remove-media',function () {
                var $parent = $(this).parent();
                var inputId = $('input[data-type="id"]', $parent);
                var inputUrl = $('input[data-type="url"]', $parent);
                var img = $('img', $parent);
                img.remove();
                inputUrl.val('');
                inputId.val('');
                inputUrl.trigger('change');
                inputId.trigger('change');
                $(this).remove();
            });
        }
    };



    $(document).ready(function () {
        g5plus_widget_acf.init();
    });
})(jQuery);