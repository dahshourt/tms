@props([
    'isNotViewer',
    'collection',
    'userGroup'
])

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th class="text-center">Promo ID</th>
            <th>Promo Subject</th>
            @if($isNotViewer)
                <th>Promo Description</th>
                <th>Status</th>
                <th>Requester</th>
                <th>Requester Department</th>
                <th>Rejection Reason</th>
                <th>Accumulative MD's</th>
                <th>Deployment Date</th>
                <th>Creation Date</th>
                <th>Last Update Date</th>
            @endif
        </tr>
        </thead>
        <tbody>
        @forelse ($collection as $item)
            @php
                $current_status = $item->getCurrentStatus()->status;
            @endphp

            <tr class="cr-row" data-toggle-details="1" data-cr-id="{{ $item->id }}">
                <th scope="row" class="align-middle text-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">
                        <button type="button" class="btn btn-clean btn-icon btn-sm mb-1 js-toggle-cr-details"
                                data-cr-id="{{ $item->id }}" aria-expanded="false" title="Toggle row details">
                            <i class="la la-angle-down"></i>
                        </button>

                        <div class="d-flex flex-column align-items-center">
                            @can('Edit ChangeRequest')
                                <a href='{{ route('edit.cr', $item->id) }}'>{{ $item->cr_no }}</a>
                            @else
                                @can('Show ChangeRequest')
                                    <a href='{{ route('change_request.show', $item->id)  }}'>{{ $item->cr_no }} </a>
                                @else
                                    {{ $item->cr_no }}
                                @endcan
                            @endcan
                        </div>
                    </div>
                </th>

                <th scope="row">{{ $item->title }}</th>
                @if($isNotViewer)
                    <td>
                                <span class="description-preview text-primary"
                                      data-description="{{ e(json_encode($item->description, JSON_UNESCAPED_UNICODE)) }}"
                                      role="button">
                                    {{ \Illuminate\Support\Str::limit($item->description, 50) }}
                                </span>
                    </td>
                    <td class="align-middle" style="padding: 1rem 1.25rem;">
                        <span class="badge badge-primary"
                              style="padding: 0.5rem 1rem; font-size: 0.8rem; font-weight: 500; border-radius: 4px;">
                                {{ $current_status?->name }}
                        </span>
                    </td>
                    <td>{{ $item->requester?->user_name }}</td>
                    <td>{{ $item->department?->name }}</td>
                    <td>{{ $item->rejectionReason?->name }}</td>
                    <td>{{ $item->accumulativeMDs?->custom_field_value }}</td>
                    <td>{{ $item->deploymentDate?->custom_field_value }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->updated_at }}</td>
                    <td></td>
                @endif
            </tr>

            <tr class="cr-details-row" data-cr-id="{{ $item->id }}" style="display:none;">
                <td colspan="12" class="p-0">
                    <div style="background: #f8f9fb; padding: 1.25rem 1rem; border-top: 2px solid #e4e6ef;">

                        <table class="table table-hover mb-0"
                               style="background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                            <thead style="background: linear-gradient(to right, #f5f8fa, #e9ecef);">
                            <tr>
                                <th class="font-weight-bold text-uppercase"
                                    style="font-size: 0.75rem; color: #5e6278; letter-spacing: 0.5px; padding: 1rem 1.25rem; border: none;">
                                    <i class="la la-users mr-1"></i> Group
                                </th>
                                <th class="font-weight-bold text-uppercase"
                                    style="font-size: 0.75rem; color: #5e6278; letter-spacing: 0.5px; padding: 1rem 1.25rem; border: none;">
                                    <i class="la la-check-circle mr-1"></i> Status
                                </th>
                                <th class="font-weight-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; color: #5e6278; letter-spacing: 0.5px; padding: 1rem 1.25rem; border: none;">
                                    <i class="la la-cog mr-1"></i> Actions
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($item->requestStatuses as $status)
                                <tr style="border-bottom: 1px solid #f3f4f6; transition: all 0.2s;">
                                    <td class="align-middle" style="padding: 1rem 1.25rem;">
                                <span class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                                    {{ $status->currentGroup->name ?? 'N/A' }}
                                </span>
                                    </td>
                                    <td class="align-middle" style="padding: 1rem 1.25rem;">
                                <span class="badge badge-primary"
                                      style="padding: 0.5rem 1rem; font-size: 0.8rem; font-weight: 500; border-radius: 4px;">
                                    ( {{ $status->status->status_name ?? 'N/A' }} )
                                    @if($status->reference_group_id)
                                        tech team ({{ $status->referenceGroup->name ?? 'N/A' }})
                                    @elseif($status->reference_group_id)
                                        by ({{ $status->previousGroup->name ?? 'N/A' }})
                                    @endif
                                </span>
                                    </td>
                                    <td class="align-middle text-center" style="padding: 1rem 1.25rem;">
                                        <div class="btn-group btn-group-sm" role="group">
                                            @can('Show ChangeRequest')
                                                <a href='{{ route('change_request.show', $item->id)  }}'
                                                   class="btn btn-light-primary btn-sm"
                                                   title="View"
                                                   style="padding: 0.4rem 0.9rem; border-radius: 4px 0 0 4px;">
                                                    <i class="la la-eye"></i> View
                                                </a>
                                            @endcan


                                            @can('Edit ChangeRequest')
                                                @if(in_array($status->new_status_id, $groupStatuses))
                                                    @if(!$status->group_id OR $status->current_group_id == $userGroup->id )
                                                        @if($item->getSetStatus()->count() > 0)
                                                            <a href='{{ route('edit.cr', $item->id, ['reference_status' => $status->id]) }}'
                                                               class="btn btn-light-success btn-sm"
                                                               title="Edit"
                                                               style="padding: 0.4rem 0.9rem; border-radius: 0 4px 4px 0;">
                                                                <i class="la la-edit"></i> Edit
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4" style="background: #fafbfc;">
                                        <i class="la la-info-circle text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mb-0 mt-2">No status records found</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="7" style="text-align:center">No Data Found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
