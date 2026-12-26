<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'kind', 'role', 'summary', 'inside', 'stack', 'url', 'building', 'color', 'plot_x', 'plot_z', 'sort', 'is_published'])]
class Project extends Model
{
    public const KINDS = ['company' => 'Companies', 'freelance' => 'Freelance products'];

    /** Plots in one row of the model. Rows are added as projects are. */
    private const COLUMNS = 4;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'plot_x' => 'integer', 'plot_z' => 'integer', 'sort' => 'integer'];
    }

    /** @param Builder<self> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderBy('id');
    }

    /**
     * The first plot that no project stands on.
     *
     * @return array{plot_x: int, plot_z: int}
     */
    public static function freePlot(): array
    {
        $taken = self::query()->get(['plot_x', 'plot_z'])->map(fn (self $p) => $p->plot_z * self::COLUMNS + $p->plot_x)->flip();

        for ($plot = 0; $taken->has($plot); $plot++);

        return ['plot_x' => $plot % self::COLUMNS, 'plot_z' => intdiv($plot, self::COLUMNS)];
    }

    /** @return array<string, mixed> What public/js/city.js needs to draw the building and its panel. */
    public function toModel(): array
    {
        return [
            'k' => $this->slug, 'b' => $this->building, 'x' => $this->plot_x, 'z' => $this->plot_z, 'h' => $this->color,
            'n' => $this->name, 'r' => $this->role, 'd' => $this->summary, 'w' => $this->inside, 's' => $this->stack,
            'u' => $this->url,
        ];
    }
}
