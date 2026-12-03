<?php

namespace App\Support;

/**
 * Turns a list of daily percentages into everything an inline SVG line chart needs.
 * Pure PHP (no framework dependency) so it is easy to unit test.
 */
final class SmoothChart
{
    /**
     * @param  list<array{label: string, rate: float|int|null}>  $days
     * @return array<string, mixed>
     */
    public static function build(array $days, int $width = 640, int $height = 160, int $target = 95): array
    {
        $values = array_values(array_filter(array_column($days, 'rate'), static fn ($rate) => $rate !== null));

        $min = $values === [] ? 85 : min(85, (int) (floor(min($values) / 5) * 5));
        $max = 100;
        $yFor = static fn (float|int $rate): float => $height - (max($min, min($max, $rate)) - $min) / ($max - $min) * $height;

        $count = count($days);
        $points = [];
        $xLabels = [];

        foreach (array_values($days) as $index => $day) {
            $x = $count > 1 ? $index / ($count - 1) * $width : 0;
            $xLabels[] = ['label' => $day['label'], 'x' => round($x, 1)];

            if ($day['rate'] !== null) {
                $points[] = [$x, $yFor($day['rate'])];
            }
        }

        $yLabels = [];
        for ($value = $max; $value >= $min; $value -= 5) {
            $yLabels[] = ['label' => $value.'%', 'y' => round($yFor($value), 1)];
        }

        $hasData = count($points) >= 2;
        $line = $hasData ? self::smoothPath($points) : '';
        $first = $hasData ? $points[0] : [0, 0];
        $last = $hasData ? $points[count($points) - 1] : [0, 0];

        return [
            'has_data' => $hasData,
            'width' => $width,
            'height' => $height,
            'line' => $line,
            'area' => $hasData ? sprintf('%s L%.1F,%d L%.1F,%d Z', $line, $last[0], $height, $first[0], $height) : '',
            'last' => [round($last[0], 1), round($last[1], 1)],
            'target_y' => round($yFor($target), 1),
            'y_labels' => $yLabels,
            'x_labels' => $xLabels,
        ];
    }

    /**
     * Catmull-Rom spline converted to cubic Bezier segments.
     * "%.1F" (capital F) keeps the decimal separator locale independent.
     *
     * @param  list<array{0: float|int, 1: float|int}>  $points
     */
    private static function smoothPath(array $points): string
    {
        $path = sprintf('M%.1F,%.1F', $points[0][0], $points[0][1]);
        $last = count($points) - 1;

        for ($i = 0; $i < $last; $i++) {
            $p0 = $points[max($i - 1, 0)];
            $p1 = $points[$i];
            $p2 = $points[$i + 1];
            $p3 = $points[min($i + 2, $last)];

            $path .= sprintf(
                ' C%.1F,%.1F %.1F,%.1F %.1F,%.1F',
                $p1[0] + ($p2[0] - $p0[0]) / 6,
                $p1[1] + ($p2[1] - $p0[1]) / 6,
                $p2[0] - ($p3[0] - $p1[0]) / 6,
                $p2[1] - ($p3[1] - $p1[1]) / 6,
                $p2[0],
                $p2[1],
            );
        }

        return $path;
    }
}
