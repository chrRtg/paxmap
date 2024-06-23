<x-admin.wrapper>
    <x-slot name="title">
        {{ __('Pdlocations') }}
    </x-slot>

    <div class="d-print-none with-border">
        <x-admin.breadcrumb href="{{ route('admin.pdlocation.index') }}"
            title="{{ __('View pdlocation') }}">{{ __('<< Back to all pdlocations') }}</x-admin.breadcrumb>
    </div>
    <div class="w-full py-2">
        <div class="min-w-full border-base-200 shadow">
            <table class="table-fixed w-full text-sm">
                <tbody>
                    <tr>
                        <td class="border-b border-slate-100 p-4 pl-8 text-slate-500">{{ __('Map') }}</td>
                        <td class="border-b border-slate-100 p-4 text-slate-500">{{ $pdlocation->map }}</td>
                    </tr>
                    <tr>
                        <td class="border-b border-slate-100 p-4 pl-8 text-slate-500">{{ __('lat') }}</td>
                        <td class="border-b border-slate-100 p-4 text-slate-500">{{ $pdlocation->lat }}</td>
                    </tr>
                    <tr>
                        <td class="border-b border-slate-100 p-4 pl-8 text-slate-500">{{ __('lon') }}</td>
                        <td class="border-b border-slate-100 p-4 text-slate-500">{{ $pdlocation->lon }}</td>
                    </tr>
                    <tr>
                        @unless ($pdlocation->name == env('APP_SUPER_ADMIN', 'super-admin'))
                            <td class="border-b border-slate-100 p-4 pl-8 text-slate-500">{{ __('Permissions') }}</td>
                            <td class="border-b border-slate-100 p-4 text-slate-500">

                                <div class="py-2">
                                    <div class="grid grid-cols-4 gap-4">
                                        @forelse ($permissions as $permission)
                                            <div class="col-span-4 sm:col-span-2 md:col-span-2">
                                                <label class="form-check-label">
                                                    <input type="checkbox" name="permissions[]"
                                                        value="{{ $permission->name }}"
                                                        {{ in_array($permission->id, $pdlocationHasPermissions) ? 'checked' : '' }}
                                                        disabled="disabled"
                                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @empty
                                            ----
                                        @endforelse
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endunless
                    <tr>
                        <td class="border-b border-slate-100 p-4 pl-8 text-slate-500">{{ __('Created') }}</td>
                        <td class="border-b border-slate-100 p-4 text-slate-500">
                            {{ $pdlocation->created_at->toDateTimeString() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-admin.wrapper>
