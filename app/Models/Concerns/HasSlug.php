<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// Gives a page an address that can be read, like /universities/istanbul-universitesi.
// It is made once and then stays, so that saved links keep working after a rename.
// يعطي الصفحة عنوانًا مقروءًا من اسمها
// يُصنع مرة واحدة ثم يبقى، فلا تتعطل الروابط المحفوظة عند تغيير الاسم
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (Model $model) {
            $model->slug ??= $model->freeSlug();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function freeSlug(): string
    {
        $base = Str::slug($this->slugSource()) ?: Str::lower(class_basename($this));
        $slug = $base;

        // "create" is the address of the empty form.
        // هذا العنوان محجوز لصفحة النموذج الفارغ
        for ($n = 2; $slug === 'create' || static::where('slug', $slug)->exists(); $n++) {
            $slug = "$base-$n";
        }

        return $slug;
    }

    abstract protected function slugSource(): string;
}
