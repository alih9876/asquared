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


    // Better way to check if form has validation errors/old input
    function hasFormErrors() {
        // Check if Laravel validation errors exist
        if ($('.alert-danger').length > 0) {
            return true;
        }
        
        // Or check if any field has old input value
        // (Laravel adds old input to fields automatically)
        // const projectId = $('#project_id').val();
        // if (projectId) {
        //     // Check if any other field has a value that wasn't from our initial AJAX load
        //     return $('input, textarea, select').not('#project_id').filter(function() {
        //         return $(this).val() !== '';
        //     }).length > 0;
        // }
        
        return false;
    }



      // Initialize form with project data when needed
    function initializeProjectData() {
        const projectId = $('#project_id').val();
         const templateId = $('#template_id').val();
    
        if (hasFormErrors()) {
                alert(projectId)
            // After validation errors - only bind change handler
            $('#project_id').on('change', function() {
                fetchProjectData($(this).val());
            });
             $('#template_id').on('change', function () {
                fetchTemplateData($(this).val());
            });
        } 
        else if (projectId && templateId) {
            // Initial load with project selected - populate data
            fetchProjectData(projectId);
             fetchTemplateData(templateId);
        }
        else if (projectId) {
            // Initial load with project selected - populate data
            fetchProjectData(projectId);
        }
        else if (templateId) {
            // Initial load with project selected - populate data
             fetchTemplateData(templateId);
        }
        
        // Always bind the change event for future changes
        $('#project_id').on('change', function() {
            fetchProjectData($(this).val());
        });
           $('#template_id').on('change', function () {
                fetchTemplateData($(this).val());
            });
    }


    function fetchProjectData(projectId) {
        if (!projectId) return;

        $.ajax({
            url: '/api/fetch_projects_data/' + projectId,
            method: 'GET',
            success: function (response) {
                if (response) {
                    console.log(response)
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
					
					$('#amenities_title').val('Amenities');
					$('#community_features_title').val('Community Features');
					$('#properties_section_title').val('Properties');
					$('#location_section_title').val('Location');

                    // Update Header Banner Image Meta Box
                    updateHeaderBannerImage(response.main_image);

                    // Update Logo Image Meta Box
                    updateLogoImage(response.logo_image);



                    // Update slider images (array of paths)
                    if (Array.isArray(response.slider_images)) {
                       
                        updateSliderImages(response.slider_images);
                    }

					
                     // Update FAQs
                    updateFaqs(response.faqs);

                    // Update amenities
                     // Update amenities if they exist in response
                    if (response.amenities && Array.isArray(response.amenities)) {
                        updateAmenities(response.amenities);
                    }

                   

                     // Update community features if they exist in response
                    if (response.amenities && Array.isArray(response.amenities)) {
                        updateCommunityFeatures(response.amenities);
                    }


                }
            },
            error: function (xhr, status, error) {
                console.error('Failed to fetch project:', error);
            }
        });
    }

    function fetchTemplateData(templateId){
          if (!templateId) return;
           $.ajax({
            url: '/api/fetch_template_data/' + templateId,
            method: 'GET',
            success: function (response) {
                if (response) {
                 
					$('#footer_line').val(response.footer_line);
                    $('#logo_text').val(response.logo_text);
                }
            },
            error: function (xhr, status, error) {
                console.error('Failed to fetch project:', error);
            }
        });
    }

      initializeProjectData();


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



    
   
	
    // Add to global scope for access in Blade template
    // window.updateAmenities = updateAmenities;
	//  $('#project_id').trigger('change');
    //   $('#template_id').trigger('change');



function updateFaqs(faqsString) {
    const container = $('#faqs-container');
    const existingRows = $('.faq-row');

    // Clear all existing FAQ rows except the first one
    if (existingRows.length > 0) {
        existingRows.slice(1).remove(); // Keep the first row
        $('#faq-row-1').find('input').val(''); // Clear first row
    }

    if (!faqsString || typeof faqsString !== 'string') return;

    // Split by $ to get individual questions
    const items = faqsString.split('$');
    items.forEach((item, index) => {
        if (!item.trim()) return;

        const [question, answer] = item.split(':');
        if (!question || !answer) return;

        // If it's the first item, fill the first row
        if (index === 0) {
            $('#faq-row-1').find('input[name="faqs[question][]"]').val(question.trim());
            $('#faq-row-1').find('input[name="faqs[answer][]"]').val(answer.trim());
            return;
        }

        // For other items, add new rows
        const next = $('.faq-row').length + 1;
        const html = `
            <div class="form-row faq-row" id="faq-row-${next}">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="faqs[question][]" placeholder="Question" value="${question.trim()}">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" name="faqs[answer][]" placeholder="Answer" value="${answer.trim()}">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-danger remove-faq" data-row="${next}">-</button>
                </div>
            </div>
        `;
        container.append(html);
    });
}




function updateSliderImages(imagePaths) {
    const $input = $('#slider_images_container input[name="images[]"]');
    const $previewContainer = $('#slider_images_container .images-wrapper ul');
    const $placeholder = $('#slider_images_container .default-placeholder-object-image');

   
    
         
    if ($input.length && $previewContainer.length) {
        $previewContainer.empty();

        
        imagePaths.forEach((path) => {
       
            const liHtml = `
                <li class="object-image-item-handler">
                    <div class="list-photo-hover-overlay">
                        <ul class="photo-overlay-actions">
                            <li>
                                <a class="mr10 btn-trigger-edit-object-image" data-toggle="tooltip" data-placement="bottom" data-original-title="">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </li>
                            <li>
                                <a class="mr10 btn-trigger-remove-object-image" data-toggle="tooltip" data-placement="bottom" data-original-title="">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="custom-image-box image-box">
                        <input type="hidden" name="images[]" value="${path}" class="image-data">
                        <img src="${path}" alt="preview image" class="preview_image">
                        <div class="image-box-actions">
                            <a class="btn-images" data-result="images[]" data-action="select-image">
                                {{ trans('core/base::forms.choose_image') }}
                            </a> |
                            <a class="btn_remove_image">
                                <span></span>
                            </a>
                        </div>
                    </div>
                </li>
            `;
            $previewContainer.append(liHtml);
        });

        $input.val(JSON.stringify(imagePaths));

        if (imagePaths.length > 0) {
            $placeholder.hide();
            $previewContainer.removeClass('hidden');
        } else {
            $placeholder.show();
            $previewContainer.addClass('hidden');
        }
    }
}



	

function updateHeaderBannerImage(imagePath) {
    const $input = $('#header_banner_image input[name="header_banner_image"]');
    const $preview = $('#header_banner_image .preview_image');
    const $placeholder = $('#header_banner_image .js-btn-trigger-add-image.default-placeholder-object-image');
    const $imageList = $('#header_banner_image .images-wrapper ul');

    if ($input.length && $preview.length) {
        // Update hidden input value
        $input.val(imagePath);

        // Update preview image (adjust URL path as needed)
        // Use the global placeholder URL from Blade
        const imageUrl = imagePath 
            ? `/storage/${imagePath}` 
            : window.PLACEHOLDER_IMAGE_URL;

        $preview.attr('src', imageUrl);

        // Toggle visibility of placeholder and image list
        if (imagePath) {
            $placeholder.hide();
            $imageList.removeClass('hidden');
        } else {
            $placeholder.show();
            $imageList.addClass('hidden');
        }
    }
}



function updateLogoImage(imagePath) {
    const $input = $('#logo_image_container input[name="logo_image"]');
    const $preview = $('#logo_image_container .preview_image');
    const $placeholder = $('#logo_image_container .default-placeholder-object-image');
    const $imageList = $('#logo_image_container .images-wrapper ul');

  
    if ($input.length && $preview.length) {
        // Update hidden input value
        $input.val(imagePath);

        // Set image preview
        const imageUrl = imagePath 
            ? `/storage/${imagePath}` 
            : window.PLACEHOLDER_IMAGE_URL;

        $preview.attr('src', imageUrl);

       
        // Toggle visibility
        if (imagePath) {
            $placeholder.hide();
            $imageList.removeClass('hidden');
        } else {
            $placeholder.show();
            $imageList.addClass('hidden');
        }
    }
 
}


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
	

     // Cache your fields
    const siteTypeSelect = $('select[name="site_type"]');
    const projectDropdown = $('select[name="project_id"]').closest('.form-group');
    const dubaiLocationDropdown = $('select[name="dubai_location_id"]').closest('.form-group');

    // Function to toggle dropdowns
    function toggleSiteTypeFields() {
       
        const selectedType = siteTypeSelect.val();

        if (selectedType == '0') {
            // Project type
            projectDropdown.show();
            dubaiLocationDropdown.hide();

            // Clear value of hidden field
            $('select[name="dubai_location_id"]').val('');
        } else if (selectedType == '1') {
            // Community type
            dubaiLocationDropdown.show();
            projectDropdown.hide();

            // Clear value of hidden field
            // $('select[name="project_id"]').val('');
            fetchProjectData($('select[name="project_id"]').val(''));
            // If you have an event function for community
            // Example: trigger change or custom event
            $('select[name="dubai_location_id"]').trigger('change');
        }
    }

    // Run on load (for edit forms)
    toggleSiteTypeFields();

    // Run when user changes Site Type
    siteTypeSelect.on('change', function() {
    
        toggleSiteTypeFields();
    });

});



     document.addEventListener("DOMContentLoaded", function() {
   
                
        function insertAtCursor(text) {
                        const editor = document.getElementById("main-content-editor");
                        
                        // For CKEditor
                        if (typeof CKEDITOR !== "undefined" && CKEDITOR.instances["main-content-editor"]) {
                            CKEDITOR.instances["main-content-editor"].insertText(text);
                            return;
                        }
                        
                        // For regular textarea
                        if (editor) {
                            const startPos = editor.selectionStart;
                            const endPos = editor.selectionEnd;
                            
                            editor.value = 
                                editor.value.substring(0, startPos) + 
                                text + 
                                editor.value.substring(endPos);
                            
                            // Move cursor to after inserted text
                            const newPos = startPos + text.length;
                            editor.setSelectionRange(newPos, newPos);
                            
                            // Trigger change event
                            const event = new Event("input", { bubbles: true });
                            editor.dispatchEvent(event);
                            
                            // Return focus
                            editor.focus();
                        }
        }
    



          // Handle tag clicks - only for the content editor
                    document.querySelectorAll(".predefined-tag").forEach(tag => {
                        tag.addEventListener("click", function() {
                            const tagName = this.getAttribute("data-tag");
                     
                            insertAtCursor("{" + tagName + "}");
                        });
                    });


        });


