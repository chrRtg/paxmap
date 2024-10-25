<x-admin.wrapper>
    <x-slot name="title">
        {{ __('Locations') }}
    </x-slot>
    <x-admin.breadcrumb href="{{ route('admin.pdlocation.index') }}"
        title="{{ __('Update location') }}">{{ __('<< Back to all locations') }}</x-admin.breadcrumb>
    <x-admin.form.errors />
    </div>
    <div class="w-full py-2 overflow-hidden">

        <form method="POST" action="{{ route('admin.pdlocation.update', $pdlocation->id) }}">
            @csrf
            @method('PUT')

            <div class="py-2">
                <x-admin.form.label for="map"
                    class="{{ $errors->has('map') ? 'text-red-400' : '' }}">{{ __('map') }}</x-admin.form.label>

                <x-admin.form.input id="map" class="{{ $errors->has('map') ? 'border-red-400' : '' }}"
                    type="text" name="map" value="{{ old('map', $pdlocation->map) }}" />
            </div>

            <div class="py-2">
                <x-admin.form.label for="lat"
                    class="{{ $errors->has('lat') ? 'text-red-400' : '' }}">{{ __('lat') }}</x-admin.form.label>

                <x-admin.form.input id="lat" class="{{ $errors->has('lat') ? 'border-red-400' : '' }}"
                    type="text" name="lat" value="{{ old('lat', $pdlocation->lat) }}" />
            </div>

            <div class="py-2">
                <x-admin.form.label for="lon"
                    class="{{ $errors->has('lon') ? 'text-red-400' : '' }}">{{ __('lon') }}</x-admin.form.label>

                <x-admin.form.input id="lon" class="{{ $errors->has('lon') ? 'border-red-400' : '' }}"
                    type="text" name="lon" value="{{ old('lon', $pdlocation->lon) }}" />
            </div>

            <div class="py">
                <x-admin.form.label for="category_id"
                    class="{{ $errors->has('category_id') ? 'text-red-400' : '' }}">{{ __('Category') }}</x-admin.form.label>
                <select name="category_id" class="input input-bordered w-full ">
                    <option value="">-- please select --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $pdlocation['category_id']) == $category->id)>
                            {!! $category->categoryType->name !!} - {!! $category->name !!}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="py-2">
                <x-admin.form.label for="description"
                    class="{{ $errors->has('description') ? 'text-red-400' : '' }}">{{ __('description') }}</x-admin.form.label>

                <x-admin.form.input id="description" class="{{ $errors->has('description') ? 'border-red-400' : '' }}"
                    type="text" name="description" value="{{ old('description', $pdlocation->description) }}" />
            </div>

            <!-- see permissions in role -->

            <div class="flex justify-end mt-4">
                <x-admin.form.button>{{ __('Update') }}</x-admin.form.button>
            </div>
        </form>
    </div>
</x-admin.wrapper>
