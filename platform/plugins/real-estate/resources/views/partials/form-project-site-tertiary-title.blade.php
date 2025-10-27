<div class="form-group">
    <label class="control-label">Tertiary Title <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="text"
               id="tertiary_title"
               name="tertiary_title"
               class="form-control"
               placeholder="Tertiary Title"
               data-counter="120"
               value="{{ $value }}" required>
        <div class="input-group-append">
            <button class="btn btn-primary" 
                    type="button"
                    id="generate_tertiary_title">
                Generate
            </button>
        </div>
    </div>
</div>