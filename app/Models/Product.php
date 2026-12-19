<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tentukan kolom mana saja yang boleh diisi (mass assignment)
    protected $fillable = [
        'name',
        'sku',
        'price',
        'stock',
        'status',
        'image',
    ];

    public function catalog()
    {
        return $this->hasOne(Catalog::class, 'product_id', 'id');
    }

    /**
     * Normalisasi input pencarian menjadi satu baris teks yang aman ditampilkan di form.
     */
    public static function normalizeSearchTerm(mixed $term): string
    {
        if (! is_string($term) && ! is_numeric($term)) {
            return '';
        }

        $normalized = preg_replace('/\s+/u', ' ', trim((string) $term));

        return trim($normalized ?? '');
    }

    /**
     * Cari produk berdasarkan nama, SKU, nama/deskripsi katalog, atau harga.
     * Mendukung harga format Indonesia (Rp 70.000, 70rb, 70k) serta rentang/batas harga.
     */
    public function scopeSearch(Builder $query, mixed $term): Builder
    {
        $term = static::normalizeSearchTerm($term);

        if ($term === '') {
            return $query;
        }

        $term = static::normalizePriceExpression($term);

        if ($priceFilter = static::parsePriceFilter($term)) {
            return static::applyPriceFilter($query, $priceFilter);
        }

        foreach (explode(' ', $term) as $token) {
            $token = trim(trim($token), ',.;:!?()[]{}\'"');

            if ($token === '' || preg_match('/^[-–—\/]+$/u', $token)) {
                continue;
            }

            $like = static::likePattern($token);
            $price = static::parsePriceAmount($token);

            $query->where(function (Builder $tokenQuery) use ($like, $price): void {
                $tokenQuery->whereRaw("products.name LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("products.sku LIKE ? ESCAPE '!'", [$like])
                    ->orWhereHas('catalog', function (Builder $catalogQuery) use ($like): void {
                        $catalogQuery->whereRaw("catalog.nama_produk LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("catalog.deskripsi LIKE ? ESCAPE '!'", [$like]);
                    });

                if ($price !== null) {
                    $tokenQuery->orWhere('products.price', $price);
                }
            });
        }

        return $query;
    }

    /**
     * Bungkus token dengan wildcard LIKE dan escape karakter %, _, ! agar dicari sebagai teks biasa.
     */
    private static function likePattern(string $token): string
    {
        return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $token) . '%';
    }

    /**
     * Rapikan penulisan harga agar mudah dikenali: "Rp 70.000", "70 ribu", "harga 70rb".
     */
    private static function normalizePriceExpression(string $term): string
    {
        $term = preg_replace('/(?<![a-z])rp\.?\s*(?=\d)/iu', 'Rp', $term) ?? $term;
        $term = preg_replace('/(\d)\s+(rb|ribu|k|jt|juta|rupiah)\b/iu', '$1$2', $term) ?? $term;
        $term = preg_replace(
            '/^harga\s+(?=(?:rp\.?\s*)?\d|di\s*(?:bawah|atas)|(?:kurang|lebih)\s+dari|antara|maks|min|<|>)/iu',
            '',
            $term
        ) ?? $term;

        $normalized = preg_replace('/\s+/u', ' ', trim($term));

        return trim($normalized ?? $term);
    }

    /**
     * Kenali query berupa rentang harga atau batas atas/bawah.
     *
     * @return array{min?: int, max?: int}|null
     */
    private static function parsePriceFilter(string $term): ?array
    {
        if (preg_match('/^antara\s+(.+?)\s+dan\s+(.+)$/iu', $term, $matches)) {
            return static::buildPriceRange($matches[1], $matches[2]);
        }

        if (preg_match('/^(.+?)\s*(?:-|–|—|s\/d|sampai|hingga)\s*(.+)$/iu', $term, $matches)) {
            return static::buildPriceRange($matches[1], $matches[2]);
        }

        if (preg_match('/^(?:di\s*bawah|kurang\s+dari|maks(?:imal)?|<=|≤|<|under|below|max)\s*(.+)$/iu', $term, $matches)) {
            $max = static::parsePriceAmount(trim($matches[1]));

            return $max !== null ? ['max' => $max] : null;
        }

        if (preg_match('/^(?:di\s*atas|lebih\s+dari|min(?:imal)?|>=|≥|>|above|over)\s*(.+)$/iu', $term, $matches)) {
            $min = static::parsePriceAmount(trim($matches[1]));

            return $min !== null ? ['min' => $min] : null;
        }

        return null;
    }

    /**
     * @return array{min: int, max: int}|null
     */
    private static function buildPriceRange(string $minValue, string $maxValue): ?array
    {
        $min = static::parsePriceAmount(trim($minValue));
        $max = static::parsePriceAmount(trim($maxValue));

        if ($min === null || $max === null) {
            return null;
        }

        return [
            'min' => min($min, $max),
            'max' => max($min, $max),
        ];
    }

    /**
     * @param  array{min?: int, max?: int}  $filter
     */
    private static function applyPriceFilter(Builder $query, array $filter): Builder
    {
        if (isset($filter['min'], $filter['max'])) {
            return $query->whereBetween('products.price', [$filter['min'], $filter['max']]);
        }

        if (isset($filter['min'])) {
            return $query->where('products.price', '>=', $filter['min']);
        }

        if (isset($filter['max'])) {
            return $query->where('products.price', '<=', $filter['max']);
        }

        return $query;
    }

    /**
     * Ubah token harga seperti "70000", "70.000", "Rp70.000", "70rb", "70k" menjadi nominal rupiah.
     */
    private static function parsePriceAmount(string $value): ?int
    {
        if (! preg_match('/^(?:rp\.?)?(\d{1,3}(?:[.,]\d{3})+|\d+)(rb|ribu|k|jt|juta|rupiah)?$/iu', $value, $matches)) {
            return null;
        }

        $number = str_replace(['.', ','], '', $matches[1]);

        if (strlen($number) > 15) {
            return null;
        }

        $unit = mb_strtolower($matches[2] ?? '');
        $multiplier = match ($unit) {
            'rb', 'ribu', 'k' => 1000,
            'jt', 'juta' => 1_000_000,
            default => 1,
        };

        $numeric = (int) $number;

        if ($numeric <= 0 || $numeric > intdiv(PHP_INT_MAX, $multiplier)) {
            return null;
        }

        return $numeric * $multiplier;
    }
}