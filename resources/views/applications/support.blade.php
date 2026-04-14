@extends('layouts.app')

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-12 subheader-transparent" id="kt_subheader">
        <div class="container d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-1">
                <div class="d-flex flex-column">
                    <h2 class="text-white font-weight-bold my-2 mr-5">{{ $title }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success mt-4">
                    {{ session('status') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">{{ $title }}</h3>
                    </div>
                </div>
                <div class="card-body">
                    <form id="appSupportForm" method="POST" action="{{ route('applications.support.bulk_update') }}">
                        @csrf
                        <table class="table table-separate table-head-custom table-checkable" id="appSupportTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Application Name</th>
                                    <th>Not Supported</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($applications)
                                    @foreach ($applications as $item)
                                    <tr>
                                        <th scope="row">{{ $item->id }}</th>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            <input type="hidden" name="apps[{{ $item->id }}]" value="0">
                                            <label class="checkbox checkbox-success">
                                                <input type="checkbox" name="apps[{{ $item->id }}]" value="1" {{ $item->app_support ? 'checked' : '' }} />
                                                <span></span>
                                            </label>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" style="text-align:center">No Data Found</td>                                   
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#appSupportTable').DataTable({
            responsive: true,
            lengthMenu: [10, 25, 50, 100],
            pageLength: 50
        });

        // Submit form normally and include all datatable inputs
        $('#appSupportForm').on('submit', function(e) {
            var form = this;
            
            // Get all inputs from DataTable and append them to the form
            var data = $('#appSupportTable').DataTable().$('input').serializeArray();
            $.each(data, function() {
                // If input already exists in the form, skip creating a new one
                if (!$(form).find('input[name="' + this.name + '"]').length) {
                    $(form).append(
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', this.name)
                            .val(this.value)
                    );
                }
            });
        });
    });
</script>
@endsection
