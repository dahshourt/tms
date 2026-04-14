<div class="card-body">


    @if($errors->any())
        <div class="m-alert m-alert--icon alert alert-danger" role="alert" id="m_form_1_msg">
            <div class="m-alert__icon">
                <i class="la la-warning"></i>
            </div>
            <div class="m-alert__text">
                There are some errors
            </div>
            <div class="m-alert__close">
                <button type="button" class="close" data-close="alert" aria-label="Close">
                </button>
            </div>
        </div>
    @endif

    <div class="form-group form-group-last">

    </div>


    <div class="form-group">
        <label>Application Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-lg" placeholder="Name" name="name"
               value="{{ isset($row) ? $row->name : old('name') }}"/>
        {!! $errors->first('name', '<span class="form-control-feedback">:message</span>') !!}
    </div>


    <div class="form-group">
        <label for="wf_type_id">Workflow Type <span class="text-danger">*</span></label>
        <select class="form-control" id="wf_type_id" name="workflow_type_id">
            <option value="">Choose...</option>
            @foreach ($workflow_subtype as $type)
                <option
                    value="{{ $type->id }}" {{ isset($row) && $row->workflow_type_id == $type->id ? "selected" : "" }} >{{ $type->name }}</option>
            @endforeach
        </select>
        {!! $errors->first('wf_type_id', '<span class="form-control-feedback">:message</span>') !!}
    </div>

    <div class="form-group">
        <label for="operation_dm">Operation DM</label>
        <select class="form-control select2" id="operation_dm" name="operation_dm" data-placeholder="Choose...">
            <option value=""></option>
            @isset($users)
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ isset($row) && $row->operation_dm == $user->id ? "selected" : "" }}>{{ $user->name }}</option>
                @endforeach
            @endisset
        </select>
        {!! $errors->first('operation_dm', '<span class="form-control-feedback">:message</span>') !!}
    </div>
    <div class="form-group">
        <label>Approval File</label>
        <div class="col-md-6">
            <input type="file" name="app_file" class="form-control form-control-lg"/>
        </div>
    </div>

    <div class="form-group">
        <label>Active</label>
        <div class="checkbox-inline">
            <label class="checkbox">
                <input type="checkbox" name="active" value="1" {{ isset($row) && $row->active == 1 ? "checked" : "" }}>
                <span></span>Yes</label>

        </div>
    </div>

    @if(isset($row) && $row->file)
        <table class="table table-bordered">
            <thead>
            <tr class="text-center">
                <th>File Name</th>
                <th>Download</th>
            </tr>
            </thead>
            <tbody class="text-center">

            <tr>
                <td>{{ $row->file }}</td>
                <td class="text-center">

                    <a href="{{ route('app.download', $row->id) }}" class="btn btn-light btn-sm">
                        Download
                    </a>
                </td>
            </tr>
            </tbody>
        </table>
    @endif


</div>

@push('script')

    <script>
        $('#user_type').change(function () {
            if ($(this).val() != 1) {
                $(".local_password_div").show();
            } else {
                $(".local_password_div").hide();
            }
        });

        $('#operation_dm').select2({
            placeholder: "Choose...",
            allowClear: true
        });

    </script>

@endpush
