<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm text-mos-gray mb-1">Название</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
    </div>

    <div>
        <label for="sort_order" class="block text-sm text-mos-gray mb-1">Порядок</label>
        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0"
               class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
    </div>

    <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))
               class="rounded border-mos-border bg-mos-dark text-mos-orange focus:ring-mos-orange">
        Показывать в меню
    </label>
</div>
