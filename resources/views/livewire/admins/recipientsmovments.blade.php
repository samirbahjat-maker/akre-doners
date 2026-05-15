<div>
    <div class="mb-3">
        <label for="searchInput" class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.search_recipiners') "
            wire:model.live="query">
    </div>
    <div class="row ">

        <div class="mb-3 col-3">
            <label for="dateInput" class="form-label">@lang('word.from')</label>
            <input type="date" class="form-control" id="dateInput" placeholder="Search for donations "
                wire:model.change="fromdate" wire:key="fromdate-{{ $fromdate }}">
        </div>
        <div class="mb-3 col-3">
            <label for="todateInput" class="form-label">@lang('word.to')</label>
            <input type="date" class="form-control" id="todateInput" placeholder="Search for donations "
                wire:model.change="todate" wire:key="fromdate-{{ $todate }}">
        </div>
        <div class="mb-3 col-auto d-flex align-items-end">
            <button class="btn btn-outline-primary" wire:click="resetdate">@lang('word.reset_date')</button>
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('word.name')</th>
                <th scope="col">@lang('word.date')</th>
                <th scope="col">@lang('word.hospital')</th>
                <th scope="col">@lang('word.blood_type')</th>
                <th scope="col">@lang('word.status')</th>
                <th scope="col">@lang('word.qty')</th>
                <th scope="col">@lang('word.accepted_by')</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($allmove as $move)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $move->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($move->request_date)->translatedFormat('M ,d Y') }}</td>
                    <td>{{ $move->hospitals->name }}</td>
                    <td>{{ $move->blood_type }}</td>
                    <td> @lang('word.'.$move->status) </td>
                    <td>{{ $move->qty_units_needed }}</td>
                    <td>{{ $move->admin->name }}</td>


                </tr>
            @endforeach


        </tbody>

    </table>


</div>
