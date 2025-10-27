<div class="form-group">
    <label class="control-label">Secondary Title <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="text"
               id="secondary_title"
               name="secondary_title"
               class="form-control"
               placeholder="Secondary Title"
               data-counter="120"
               value="{{ $value }}" required>
        <div class="input-group-append">
            <button class="btn btn-primary" 
                    type="button"
                    id="generate_secondary_title">
                Generate
            </button>
        </div>
    </div>
</div>