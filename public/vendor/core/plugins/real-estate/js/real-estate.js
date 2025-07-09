!function(e){var t={};function n(a){if(t[a])return t[a].exports;var r=t[a]={i:a,l:!1,exports:{}};return e[a].call(r.exports,r,r.exports,n),r.l=!0,r.exports}n.m=e,n.c=t,n.d=function(e,t,a){n.o(e,t)||Object.defineProperty(e,t,{enumerable:!0,get:a})},n.r=function(e){"undefined"!=typeof Symbol&&Symbol.toStringTag&&Object.defineProperty(e,Symbol.toStringTag,{value:"Module"}),Object.defineProperty(e,"__esModule",{value:!0})},n.t=function(e,t){if(1&t&&(e=n(e)),8&t)return e;if(4&t&&"object"==typeof e&&e&&e.__esModule)return e;var a=Object.create(null);if(n.r(a),Object.defineProperty(a,"default",{enumerable:!0,value:e}),2&t&&"string"!=typeof e)for(var r in e)n.d(a,r,function(t){return e[t]}.bind(null,r));return a},n.n=function(e){var t=e&&e.__esModule?function(){return e.default}:function(){return e};return n.d(t,"a",t),t},n.o=function(e,t){return Object.prototype.hasOwnProperty.call(e,t)},n.p="/",n(n.s=317)}({317:function(e,t,n){e.exports=n(318)},318:function(e,t){var n=function(){new RvMediaStandAlone(".js-btn-trigger-add-image",{onSelectFiles:function(e,t){var n=t.closest(".object-images-wrapper").find(".images-wrapper .list-gallery-media-images");n.removeClass("hidden"),$(".default-placeholder-object-image").addClass("hidden"),_.forEach(e,(function(e){var a=$(document).find("#object_select_image_template").html().replace(/__name__/gi,t.attr("data-name")),r=$('<li class="object-image-item-handler">'+a+"</li>");r.find(".image-data").val(e.url),r.find(".preview_image").attr("src",e.thumb).show(),n.append(r)}))}}),new RvMediaStandAlone(".images-wrapper .btn-trigger-edit-object-image",{onSelectFiles:function(e,t){var n=_.first(e),a=t.closest(".object-image-item-handler").find(".image-box"),r=t.closest(".list-gallery-media-images");a.find(".image-data").val(n.url),a.find(".preview_image").attr("src",n.thumb).show(),_.forEach(e,(function(e,t){if(t){var n=$(document).find("#object_select_image_template").html().replace(/__name__/gi,a.find(".image-data").attr("name")),i=$('<li class="object-image-item-handler">'+n+"</li>");i.find(".image-data").val(e.url),i.find(".preview_image").attr("src",e.thumb).show(),r.append(i)}}))}})};$(document).ready((function(){n(),$("body").on("click",".list-gallery-media-images .btn_remove_image",(function(e){e.preventDefault(),$(this).closest("li").remove()})),$(document).on("click",".btn-trigger-remove-object-image",(function(e){e.preventDefault(),$(this).closest(".object-image-item-handler").remove(),0===$(".list-gallery-media-images").find(".object-image-item-handler").length&&$(".default-placeholder-object-image").removeClass("hidden")})),$(document).on("change","#type",(function(e){"rent"===$(e.currentTarget).val()?$("#period").closest(".form-group").removeClass("hidden").fadeIn():$("#period").closest(".form-group").addClass("hidden").fadeOut()})),$(document).on("change","#never_expired",(function(e){!0===$(e.currentTarget).is(":checked")?$("#auto_renew").closest(".form-group").addClass("hidden").fadeOut():$("#auto_renew").closest(".form-group").removeClass("hidden").fadeIn()}))}))}});
$("#purpose").on('change', function(){
	if($(this).val() == 'buy' || $(this).val() == 'commercial buy' || $(this).val() == 'sale' ){
		$("#rent_cycle").closest(".form-group").addClass("hidden");
		$("#Cheques").closest(".form-group").addClass("hidden");
	}else{
		$("#rent_cycle").closest(".form-group").removeClass("hidden").fadeIn();
		$("#Cheques").closest(".form-group").removeClass("hidden").fadeIn();
	}
});
$(document).ready(function(){
	if($("#purpose").val() == 'buy' || $("#purpose").val() == 'commercial buy' || $("#purpose").val() == 'sale' ){
		$("#rent_cycle").closest(".form-group").addClass("hidden");
		$("#Cheques").closest(".form-group").addClass("hidden");
	}else{
		$("#rent_cycle").closest(".form-group").removeClass("hidden").fadeIn();
		$("#Cheques").closest(".form-group").removeClass("hidden").fadeIn();
	}

	 function toggleLogoFields() {
	
        const selectedType = $('#logo_type').val();
        const $logoText = $('#logo_text');
        const $logoImageContainer = $('#logo_image_container');

        if (selectedType == 1) {
            // Show Text, Hide Image
            $logoText.closest('.form-group').show();
            $logoText.prop('required', true);

            $logoImageContainer.closest('.form-group').hide();
            $logoImageContainer.find('input[name="logo_image"]').prop('required', false);
        } else if (selectedType == 2) {
            // Show Image, Hide Text
            $logoText.closest('.form-group').hide();
            $logoText.prop('required', false);

            $logoImageContainer.closest('.form-group').show();
            $logoImageContainer.find('input[name="logo_image"]').prop('required', true);
        }
    }

	// Initial load
    toggleLogoFields();

	 // On change
    $('#logo_type').on('change', toggleLogoFields);


	 $('#project_id').on('change', function () {
        const projectId = $(this).val();
		const templateId = $('#template_id').val();
        if (!projectId) return;

        $.ajax({
            url: '/api/fetch_projects_data/' + projectId + '/' + templateId,
            method: 'GET',
            success: function (response) {
                if (response) {
                    $('#heading').val(response.name);
                    $('#sub_title').val(response.name);
					$('#whatsapp_number').val(response.whatsapp);
                    $('#phone_number').val(response.phone);
					$('#email').val(response.email);
					$('#facebook').val(response.facebook);
                    $('#twitter').val(response.twitter);
					$('#instagram').val(response.instagram);
					$('#linkedin').val(response.linkedIn);
					$('#address').val(response.address);
					$('#video').val(response.video);
					$('#footer_line').val(response.footer_line);
					$('#amenities_title').val('Amenities');
					$('#community_features_title').val('Community Features');
					$('#property_section_title').val('Properties');
					$('#location_section_title').val('Location');


					
                   
                }
            },
            error: function (xhr, status, error) {
                console.error('Failed to fetch project:', error);
            }
        });
    });


	 $('#project_id').trigger('change');

	

	  $(document).on('click', '.js-delete-image', function (e) {
        e.preventDefault();
        const $imageItem = $(this).closest('.object-image-item-handler');
        const $input = $imageItem.find('input[type="hidden"]');
        const fieldName = $input.attr('name');

        // Clear the input value
        $input.val('');

        // Hide the image container
        $imageItem.remove();

        // Show the placeholder
        $(`[data-name="${fieldName}].default-placeholder-object-image`).removeClass('hidden');

        // Trigger change event for validation
        $input.trigger('change');
    });
	
});