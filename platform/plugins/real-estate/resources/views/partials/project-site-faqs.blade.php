<style type="text/css">
.custom-icon-input {
    position: relative;
    overflow: hidden;
}
.custom-icon-input input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview {
    width: 40px;
    height: 40px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="faqs-wrapper">
    @php
        $faqs = old('faqs', isset($object) ? $object->faqs : []);
    @endphp
    <div id="faqs-container">
        @if(is_array($faqs['question'] ?? null) && count($faqs['question']) > 0)
            @foreach($faqs['question'] as $index => $question)
                <div class="form-row faq-row" id="faq-row-{{ $index+1 }}">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="faqs[question][]" placeholder="Question" value="{{ $question }}">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="faqs[answer][]" placeholder="Answer" value="{{ $faqs['answer'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-faq" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-faq" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row faq-row" id="faq-row-1">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="faqs[question][]" placeholder="Question">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" name="faqs[answer][]" placeholder="Answer">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-faq" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.add-faq', function() {
            var rows = $('.faq-row').length;
            var next = rows + 1;
            var html = '<div class="form-row faq-row" id="faq-row-' + next + '">';
            html += '<div class="col-md-5">';
            html += '<input type="text" class="form-control" name="faqs[question][]" placeholder="Question">';
            html += '</div>';
            html += '<div class="col-md-5">';
            html += '<input type="text" class="form-control" name="faqs[answer][]" placeholder="Answer">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-faq" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#faqs-container').append(html);
        });

        $(document).on('click', '.remove-faq', function() {
            var row = $(this).data('row');
            $('#faq-row-' + row).remove();
        });
    });
</script>
