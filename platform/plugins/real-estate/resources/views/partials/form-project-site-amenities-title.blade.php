<div class="form-group">
    <label class="control-label">Amenities Title <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="text"
               id="amenities_title"
               name="amenities_title"
               class="form-control"
               placeholder="Amenities"
               data-counter="120"
               value="{{ $value }}" required>
        <div class="input-group-append">
            <button class="btn btn-primary" 
                    type="button"
                    id="generate_amenities_title">
                Generate
            </button>
        </div>
    </div>
</div>