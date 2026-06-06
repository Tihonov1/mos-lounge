<div class="space-y-4">
    <div>
        <label for="category_id" class="block text-sm text-mos-gray mb-1">Категория</label>
        <select name="category_id" id="category_id" required
                class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $dish->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="name" class="block text-sm text-mos-gray mb-1">Название</label>
        <input type="text" name="name" id="name" value="{{ old('name', $dish->name ?? '') }}" required
               class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
    </div>

    <div>
        <label for="description" class="block text-sm text-mos-gray mb-1">Описание</label>
        <textarea name="description" id="description" rows="3"
                  class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">{{ old('description', $dish->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="block text-sm text-mos-gray mb-1">Цена (₽)</label>
            <input type="number" name="price" id="price" value="{{ old('price', $dish->price ?? '') }}" required min="0"
                   class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
        </div>
        <div>
            <label for="portion" class="block text-sm text-mos-gray mb-1">Порция</label>
            <input type="text" name="portion" id="portion" value="{{ old('portion', $dish->portion ?? '') }}" placeholder="170 мл / 280 г"
                   class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="sort_order" class="block text-sm text-mos-gray mb-1">Порядок</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $dish->sort_order ?? 0) }}" min="0"
                   class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $dish->is_active ?? true))
               class="rounded border-mos-border bg-mos-dark text-mos-orange focus:ring-mos-orange">
        Показывать в меню
    </label>
</div>
