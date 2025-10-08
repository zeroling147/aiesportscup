@foreach ($games as $game)
    <tr>
        <td class="w-60 checkbox">
            <label class="table-custom-checkbox">
                <input type="checkbox" name="ids[]" class="table-hidden-checkbox checkbox-item"
                    value="{{ $game->id }}" data-url="{{ route('admin.banners.delete-all') }}">
                <span class="table-custom-checkmark custom-checkmark"></span>
            </label>
        </td>

        <td>{{ $games->perPage() * ($games->currentPage() - 1) + $loop->iteration }}</td>
        <td>
            <img class="table-img" height="35px" src="{{ asset($game->imageUrl ?? '') }}" alt="imageUrl">
        </td>
        <td class="text-center">
            @can('banners-update')
                <label class="switch">
                    <input type="checkbox" {{ $game->status == 1 ? 'checked' : '' }} class="status"
                        data-url="{{ route('admin.banners.status', $game->id) }}">
                    <span class="slider round"></span>
                </label>
            @else
                <div class="badge bg-{{ $game->status == 1 ? 'success' : 'danger' }}">
                    {{ $game->status == 1 ? 'Active' : 'Deactive' }}
                </div>
            @endcan
        </td>
        <td>
            <div class="dropdown table-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @can('banners-update')
                        <li>
                            <a href="#edit-banner-modal" class="edit-banner-btn" data-bs-toggle="modal"
                                data-url="{{ route('admin.banners.update', $game->id) }}"
                                data-image="{{ asset($game->imageUrl) }}" data-status="{{ $game->status }}">
                                <i class="fal fa-edit"></i>
                                {{ __('Edit') }}
                            </a>
                        </li>
                    @endcan
                    @can('banners-delete')
                        <li>
                            <a href="{{ route('admin.banners.destroy', $game->id) }}" class="confirm-action"
                                data-method="DELETE">
                                <i class="fal fa-trash-alt"></i>
                                {{ __('Delete') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </div>
        </td>
    </tr>
@endforeach
