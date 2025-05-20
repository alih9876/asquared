<style type="text/css">
.custom-image-box input.label{
    position: absolute;
    top: 38px;
    border: none;
    background: none;
}
</style>


<div class="object-images-wrapper">
    @php 
    $pps = old('payment_plans', !empty($object) ? $object->payment_plans : null); 
    //print_r($pps);
    @endphp
    <div class="images-wrapper">
        <div class="pp-wrapper">
           <div class="col-12" id="insta-div">
            @if(isset($pps->installment) && is_array($pps->installment) && count($pps->installment) > 0)
            @foreach($pps->installment as $ind=>$pp)
            <div class="form-group row insta-row" id="insta-row{{($ind+1)}}" >
                <div class="col-md-3">
                    <input class="form-control" type="text" id="inst{{($ind+1)}}" name="payment_plans[installment][]" placeholder="Installment" value="{{$pp}}">
                </div>
                <div class="col-md-3">
                    <input class="form-control" type="text" id="ms{{($ind+1)}}" name="payment_plans[milestone][]" placeholder="Milestone" value="{{$pps->milestone[$ind]}}">
                </div>
                <div class="col-md-3">
                    <input class="form-control" type="text" id="msd{{($ind+1)}}" name="payment_plans[milestone_due][]" placeholder="Milestone Due On" value="{{$pps->milestone_due[$ind]}}">
                </div>
                <div class="col-md-2">
                    <input class="form-control" type="text" id="payment{{($ind+1)}}" name="payment_plans[payment][]" placeholder="Payment"  value="{{$pps->payment[$ind]}}">
                </div>
                @if($ind == 0)
                <div class="col-md-1">
                    <a class="add_installment btn btn-primary" data-row="{{($ind+1)}}"><i class="fa fa-plus"></i></a>
                </div>
                @else
                <div class="col-md-1">
                    <a class="remove_installment btn btn-primary" data-row="{{($ind+1)}}"><i class="fa fa-minus"></i></a>
                </div>
                @endif
            </div>
            @endforeach
            @else
            <div class="form-group row insta-row" id="insta-row1" >
                <div class="col-md-3">
                    <input class="form-control" type="text" id="inst1" name="payment_plans[installment][]" placeholder="Installment">
                </div>
                <div class="col-md-3">
                    <input class="form-control" type="text" id="ms1" name="payment_plans[milestone][]" placeholder="Milestone">
                </div>
                <div class="col-md-3">
                    <input class="form-control" type="text" id="ms1" name="payment_plans[milestone_due][]" placeholder="Milestone Due On">
                </div>
                <div class="col-md-2">
                    <input class="form-control" type="text" id="payment1" name="payment_plans[payment][]" placeholder="Payment">
                </div>
                <div class="col-md-1">
                    <a class="add_installment btn btn-primary" data-row="1"><i class="fa fa-plus"></i></a>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $(document).on("click", ".add_installment", function(){
            var insts = $(".insta-row");
            var rows = insts.length;
            var new_row = rows+1;

            var new_row_html = '<div class="form-group row insta-row" id="insta-row'+new_row+'" >';
            new_row_html  += '<div class="col-md-3">';
            new_row_html  += '<input class="form-control" type="text" id="inst'+new_row+'" name="payment_plans[installment][]" placeholder="Installment">';
            new_row_html  += '</div>';
            new_row_html  += ' <div class="col-md-3">';
            new_row_html  += '<input class="form-control" type="text" id="ms'+new_row+'" name="payment_plans[milestone][]" placeholder="Milestone">';
            new_row_html  += '</div>';
            new_row_html  += ' <div class="col-md-3">';
            new_row_html  += '<input class="form-control" type="text" id="ms'+new_row+'" name="payment_plans[milestone_due][]" placeholder="Milestone Due On">';
            new_row_html  += '</div>';
            new_row_html  += '<div class="col-md-2">';
            new_row_html  += '<input class="form-control" type="text" id="payment'+new_row+'" name="payment_plans[payment][]" placeholder="Payment">';
            new_row_html  += '</div>';
            new_row_html  += '<div class="col-md-1">';
            new_row_html  += '<a class="remove_installment btn btn-primary" data-row="'+new_row+'"><i class="fa fa-minus"></i></a>';
            new_row_html  += '</div>';
            new_row_html  += '</div>';

            $("#insta-div").append(new_row_html);

        });
        $(document).on("click", ".remove_installment", function(){
            var row = $(this).data('row');
            var remo_roow = "#insta-row"+row;
            $(remo_roow).remove();  
        });
    });
</script>
