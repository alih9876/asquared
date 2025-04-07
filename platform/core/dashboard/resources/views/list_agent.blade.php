@extends('core/base::layouts.agent.master')
@section('content')
            

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title ">Properties</h4>
                            </div>
                            <div class="card-body">
                                <a href="{{route('agent/create-properties')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Create</a>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class=" text-primary">
                                       <tr>
                                                        <th><input type="checkbox" name="select_all"></th>
                                                        <th>ID</th>
                                                        <th>IMAGE</th>
                                                        <th>NAME</th>
                                                        <th>STATUS</th>
                                                        <th>MODERATION STATUS</th>
                                                        <th><img width="20" src="http://springfield-re.com/vendor/core/images/flags/us.svg"> <img width="20" src="http://springfield-re.com/vendor/core/images/flags/ae.svg"></th>
                                                        <th>OPERATIONS</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                @foreach($properties as $p)

                                                <tr>
                                                    <td><input type="checkbox" name="checkbox" value="{{$p->id}}"></td>
                                                    <td>{{$p->id}}</td>
                                                    <td><img src="{{asset('public/storage/'.$p->image)}}" alt="{{ __('preview image') }}" class="preview_image" width="50"></td>
                                                    <td>{{$p->name}}</td>
                                                    <td><button class="btn btn-info">{{ucfirst($p->status)}}</button></td>
                                                    <td><button class="btn btn-primary">{{ucfirst($p->moderation_status)}}</button></td>    
                                                    <td><i class="fa fa-check text-green"></i> <i class="fa fa-plus text-blue"></i></td>    
                                                    <td><a href="{{route('agent/edit/property',['id'=>$p->id])}}"><i class="fa fa-edit"></i></a>

                                                        <a href="{{route('agent/delete/property',['id'=>$p->id])}}"><i class="fa fa-trash"></i></a>
                                                    </td>                                                                                                                                                            
                                                </tr>

                                                @endforeach
                                            </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


@stop