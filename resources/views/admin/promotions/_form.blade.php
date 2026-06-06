<div class="space-y-4">
    <div>
        <label for="title" class="block text-sm text-mos-gray mb-1">Заголовок</label>
        <input type="text" name="title" id="title" value="{{ old('title', $promotion->title ?? '') }}" required
               class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
    </div>

    <div>
        <label for="description" class="block text-sm text-mos-gray mb-1">Описание</label>
        <textarea name="description" id="description" rows="4" required
                  class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">{{ old('description', $promotion->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="valid_until" class="block text-sm text-mos-gray mb-1">Действует до</label>
            <input type="date" name="valid_until" id="valid_until"
                   value="{{ old('valid_until', $promotion?->valid_until?->format('Y-m-d') ?? '') }}"
                   class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
        </div>
        <div>
            <label for="sort_order" class="block text-sm text-mos-gray mb-1">Порядок</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $promotion->sort_order ?? 0) }}" min="0"
                   class="w-full bg-mos-dark border border-mos-border rounded-lg px-4 py-2.5 text-mos-text focus:outline-none focus:border-mos-orange">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promotion->is_active ?? true))
               class="rounded border-mos-border bg-mos-dark text-mos-orange focus:ring-mos-orange">
        Активна
    </label>
</div>
